<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // ── Liste des utilisateurs ────────────────────────────────────────────────
    public function index()
    {
        $users = User::with('service')->get();
        return response()->json($users);
    }

    // ── Créer un utilisateur ──────────────────────────────────────────────────
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'        => 'required|string|max:255',
            'prenom'     => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6',
            'role'       => 'required|in:infirmier,medecin,administrateur,direction',
            'service_id' => 'nullable|exists:services,id',
        ]);

        $user = User::create([
            'nom'        => $data['nom'],
            'prenom'     => $data['prenom'],
            'email'      => $data['email'],
            'password'   => Hash::make($data['password']),
            'role'       => $data['role'],
            'service_id' => $data['service_id'] ?? null,
            'actif'      => true,
        ]);

        return response()->json([
            'message' => 'Utilisateur créé avec succès',
            'user'    => $user->load('service'),
        ], 201);
    }

    // ── Détail d'un utilisateur ───────────────────────────────────────────────
    public function show($id)
    {
        $user = User::with('service')->findOrFail($id);
        return response()->json($user);
    }

    // ── Modifier un utilisateur ───────────────────────────────────────────────
    // Validation explicite pour éviter la faille mass assignment via $request->all()
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'nom'        => 'sometimes|string|max:255',
            'prenom'     => 'sometimes|string|max:255',
            'email'      => 'sometimes|email|unique:users,email,' . $id,
            'password'   => 'sometimes|nullable|min:6',
            'role'       => 'sometimes|in:infirmier,medecin,administrateur,direction',
            'service_id' => 'sometimes|nullable|exists:services,id',
        ]);

        // Hash du mot de passe uniquement s'il est fourni et non vide
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return response()->json([
            'message' => 'Utilisateur modifié avec succès',
            'user'    => $user->load('service'),
        ]);
    }

    // ── Supprimer un utilisateur ──────────────────────────────────────────────
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'message' => 'Utilisateur supprimé avec succès',
        ]);
    }

    // ── Activer / Désactiver un utilisateur ───────────────────────────────────
    public function toggleActif($id)
    {
        $user = User::findOrFail($id);
        $user->update(['actif' => !$user->actif]);

        return response()->json([
            'message' => $user->actif ? 'Utilisateur activé' : 'Utilisateur désactivé',
            'user'    => $user->load('service'),
        ]);
    }
}
