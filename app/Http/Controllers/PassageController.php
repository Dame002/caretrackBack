<?php

namespace App\Http\Controllers;

use App\Models\Passage;
use Illuminate\Http\Request;

class PassageController extends Controller
{
    /**
     * Liste tous les passages (avec relations).
     */
    public function index()
    {
        $passages = Passage::with(['patient', 'triage', 'constantes', 'consultations'])
            ->orderByDesc('date_arrivee')
            ->get();

        return response()->json($passages);
    }

    /**
     * ✅ Crée un nouveau passage pour un patient existant.
     * Appelé depuis la fiche patient → bouton "Nouveau passage".
     */
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
        ]);

        $passage = Passage::create([
            'patient_id'   => $request->patient_id,
            'date_arrivee' => now(),
            'statut'       => 'en_attente_triage',
        ]);

        // Charger la relation patient pour la réponse
        $passage->load('patient');

        return response()->json([
            'message' => 'Nouveau passage créé',
            'passage' => $passage,
        ], 201);
    }

    /**
     * ✅ Détail d'un passage avec toutes ses relations.
     * Appelé par GET /passages/{id} depuis le frontend.
     */
    public function show($id)
    {
        $passage = Passage::with([
            'patient',
            'triage.user',
            'constantes',
            'consultations.user',
        ])->findOrFail($id);

        return response()->json($passage);
    }

    /**
     * Mise à jour d'un passage (statut, date_sortie, motif_sortie…).
     */
    public function update(Request $request, $id)
    {
        $passage = Passage::findOrFail($id);
        $passage->update($request->all());

        return response()->json([
            'message' => 'Passage mis à jour',
            'passage' => $passage,
        ]);
    }

    /**
     * Supprime un passage.
     */
    public function destroy($id)
    {
        Passage::findOrFail($id)->delete();

        return response()->json(['message' => 'Passage supprimé']);
    }
}
