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

    // Créer un patient (+ passage automatique)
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

        $passage = Passage::create([
            'patient_id'   => $patient->id,
            'date_arrivee' => now(),
            'statut'       => 'en_attente_triage',
        ]);

        return response()->json([
            'message' => 'Patient enregistré avec succès',
            'patient' => $patient,
            'passage' => $passage,
        ], 201);
    }

    // Détail d'un patient
    public function show($id)
    {
        $patient = Patient::with([
            'passages.triage',
            'passages.constantes',
            'passages.consultations',
            'edits.user',
        ])->findOrFail($id);

        return response()->json($patient);
    }

    // ✅ MODIFIÉ — validation stricte + audit trail + relations rechargées
    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);

        $validated = $request->validate([
            'nom'             => 'sometimes|required|string|max:255',
            'prenom'          => 'sometimes|required|string|max:255',
            'date_naissance'  => 'sometimes|required|date',
            'telephone'       => 'nullable|string|max:30',
            'contact_urgence' => 'nullable|string|max:255',
            'antecedents'     => 'nullable|string',
        ]);

        // Capture le diff champ par champ avant d'appliquer les changements
        foreach ($validated as $champ => $nouvelleValeur) {
            $ancienneValeur = $patient->{$champ};

            if ((string) $ancienneValeur !== (string) $nouvelleValeur) {
                $patient->edits()->create([
                    'user_id'         => auth()->id(),
                    'champ'           => $champ,
                    'ancienne_valeur' => $ancienneValeur,
                    'nouvelle_valeur' => $nouvelleValeur,
                ]);
            }
        }

        $patient->update($validated);

        // ✅ FIX — recharge les relations, sinon le frontend perd
        // passages/edits après un setPatient(res.patient)
        $patient->load([
            'passages.triage',
            'passages.constantes',
            'passages.consultations',
            'edits.user',
        ]);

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
