<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // Liste des services
    public function index()
    {
        $services = Service::with('users')->get();
        return response()->json($services);
    }

    // Créer un service
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'code' => 'required|string|unique:services',
            'capacite_boxes' => 'required|integer'
        ]);

        $service = Service::create($request->all());

        return response()->json([
            'message' => 'Service créé avec succès',
            'service' => $service
        ], 201);
    }

    // Détail d'un service
    public function show($id)
    {
        $service = Service::with('users')->findOrFail($id);
        return response()->json($service);
    }

    // Modifier un service
    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        $service->update($request->all());

        return response()->json([
            'message' => 'Service modifié avec succès',
            'service' => $service
        ]);
    }

    // Supprimer un service
    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return response()->json([
            'message' => 'Service supprimé avec succès'
        ]);
    }
}