<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\Passage;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    // Liste des consultations
    public function index()
    {
        $consultations = Consultation::with([
            'passage.patient',
            'user'
        ])->get();
        return response()->json($consultations);
    }

    // Créer une consultation
    public function store(Request $request)
    {
        $request->validate([
            'passage_id' => 'required|exists:passages,id',
            'examen_clinique' => 'nullable|string',
            'diagnostic' => 'nullable|string',
            'prescription' => 'nullable|string',
            'decision_sortie' => 'nullable|in:retour_domicile,hospitalisation,transfert'
        ]);

        $consultation = Consultation::create([
            'passage_id' => $request->passage_id,
            'user_id' => $request->user()->id,
            'examen_clinique' => $request->examen_clinique,
            'diagnostic' => $request->diagnostic,
            'prescription' => $request->prescription,
            'decision_sortie' => $request->decision_sortie
        ]);

        // Mettre à jour le statut du passage
        $passage = Passage::findOrFail($request->passage_id);
        $passage->update([
            'statut' => 'en_consultation'
        ]);

        return response()->json([
            'message' => 'Consultation créée avec succès',
            'consultation' => $consultation
        ], 201);
    }

    // Détail d'une consultation
    public function show($id)
    {
        $consultation = Consultation::with([
            'passage.patient',
            'user'
        ])->findOrFail($id);

        return response()->json($consultation);
    }

    // Modifier une consultation
    public function update(Request $request, $id)
    {
        $consultation = Consultation::findOrFail($id);

        $consultation->update($request->all());

        return response()->json([
            'message' => 'Consultation modifiée avec succès',
            'consultation' => $consultation
        ]);
    }

    // Clôturer un dossier
    public function cloture(Request $request, $id)
    {
        $request->validate([
            'decision_sortie' => 'required|in:retour_domicile,hospitalisation,transfert',
            'motif_sortie' => 'nullable|string'
        ]);

        $consultation = Consultation::findOrFail($id);
        $consultation->update([
            'decision_sortie' => $request->decision_sortie
        ]);

        // Mettre à jour le passage
        $passage = Passage::findOrFail($consultation->passage_id);
        $passage->update([
            'statut' => 'sorti',
            'date_sortie' => now(),
            'motif_sortie' => $request->motif_sortie
        ]);

        return response()->json([
            'message' => 'Dossier clôturé avec succès'
        ]);
    }

    // File d'attente médecin
    public function fileAttente()
    {
        $passages = Passage::with(['patient', 'triage'])
            ->where('statut', 'en_attente_medecin')
            ->orderByRaw("FIELD(triage_couleur, 'rouge', 'orange', 'jaune', 'vert')")
            ->get();

        return response()->json($passages);
    }
}