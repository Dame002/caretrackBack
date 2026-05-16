<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Passage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PatientController extends Controller
{
    // Liste des patients
    public function index()
    {
        $patients = Patient::with('passages')->get();
        return response()->json($patients);
    }

    // ✅ CORRIGÉ — retourne aussi le passage créé automatiquement
    public function store(Request $request)
    {
        $request->validate([
            'nom'             => 'required|string',
            'prenom'          => 'required|string',
            'date_naissance'  => 'required|date',
            'telephone'       => 'nullable|string',
            'contact_urgence' => 'nullable|string',
            'antecedents'     => 'nullable|string',
        ]);

        $numero_dossier = 'PAT-' . strtoupper(Str::random(8));

        $patient = Patient::create([
            'numero_dossier'  => $numero_dossier,
            'nom'             => $request->nom,
            'prenom'          => $request->prenom,
            'date_naissance'  => $request->date_naissance,
            'telephone'       => $request->telephone,
            'contact_urgence' => $request->contact_urgence,
            'antecedents'     => $request->antecedents,
        ]);

        // Créer automatiquement un premier passage
        $passage = Passage::create([
            'patient_id'  => $patient->id,
            'date_arrivee' => now(),
            'statut'      => 'en_attente_triage',
        ]);

        return response()->json([
            'message' => 'Patient enregistré avec succès',
            'patient' => $patient,
            'passage' => $passage,   // ← nécessaire pour redirect vers triage
        ], 201);
    }

    // Détail d'un patient
    public function show($id)
    {
        $patient = Patient::with([
            'passages.triage',
            'passages.constantes',
            'passages.consultations',
        ])->findOrFail($id);

        return response()->json($patient);
    }

    // Modifier un patient
    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);
        $patient->update($request->all());

        return response()->json([
            'message' => 'Patient modifié avec succès',
            'patient' => $patient,
        ]);
    }

    // Supprimer un patient
    public function destroy($id)
    {
        Patient::findOrFail($id)->delete();

        return response()->json(['message' => 'Patient supprimé avec succès']);
    }

    // Rechercher un patient
    public function search(Request $request)
    {
        $query = $request->get('q');

        $patients = Patient::where('nom', 'like', "%$query%")
            ->orWhere('prenom', 'like', "%$query%")
            ->orWhere('telephone', 'like', "%$query%")
            ->orWhere('numero_dossier', 'like', "%$query%")
            ->get();

        return response()->json($patients);
    }
}
