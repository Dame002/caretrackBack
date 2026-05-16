<?php

namespace App\Http\Controllers;

use App\Models\Triage;
use App\Models\Passage;
use Illuminate\Http\Request;

class TriageController extends Controller
{
    // ── Liste des triages ─────────────────────────────────────────────────────
    public function index()
    {
        $triages = Triage::with(['passage.patient', 'user'])->get();
        return response()->json($triages);
    }

    // ── Effectuer un triage ───────────────────────────────────────────────────
    public function store(Request $request)
    {
        $data = $request->validate([
            'passage_id' => 'required|exists:passages,id',
            'couleur'    => 'required|in:rouge,orange,jaune,vert',
            'symptomes'  => 'nullable|string',
        ]);

        $triage = Triage::create([
            'passage_id'  => $data['passage_id'],
            'user_id'     => $request->user()->id,
            'couleur'     => $data['couleur'],
            'symptomes'   => $data['symptomes'] ?? null,
            'date_triage' => now(),
        ]);

        // Mettre à jour le statut + couleur du passage
        Passage::findOrFail($data['passage_id'])->update([
            'statut'         => 'en_attente_medecin',
            'triage_couleur' => $data['couleur'],
        ]);

        return response()->json([
            'message' => 'Triage effectué avec succès',
            'triage'  => $triage->load(['passage.patient', 'user']),
        ], 201);
    }

    // ── Détail d'un triage ────────────────────────────────────────────────────
    public function show($id)
    {
        $triage = Triage::with(['passage.patient', 'user'])->findOrFail($id);
        return response()->json($triage);
    }

    // ── Modifier un triage ────────────────────────────────────────────────────
    public function update(Request $request, $id)
    {
        $triage = Triage::findOrFail($id);

        $data = $request->validate([
            'couleur'   => 'sometimes|in:rouge,orange,jaune,vert',
            'symptomes' => 'sometimes|nullable|string',
        ]);

        $triage->update($data);

        // Mettre à jour triage_couleur dans le passage SEULEMENT si couleur fournie
        if (isset($data['couleur'])) {
            Passage::findOrFail($triage->passage_id)->update([
                'triage_couleur' => $data['couleur'],
            ]);
        }

        return response()->json([
            'message' => 'Triage modifié avec succès',
            'triage'  => $triage->load(['passage.patient', 'user']),
        ]);
    }

    // ── Patients en attente de triage ─────────────────────────────────────────
    public function enAttente()
    {
        $passages = Passage::with('patient')
            ->where('statut', 'en_attente_triage')
            ->orderBy('date_arrivee', 'asc')
            ->get();

        return response()->json($passages);
    }
}
