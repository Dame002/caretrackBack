<?php

namespace App\Http\Controllers;

use App\Models\Passage;
use App\Models\Patient;
use App\Models\Triage;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function stats()
    {
        // Nombre total de patients aujourd'hui
        $patientsAujourdhui = Passage::whereDate('date_arrivee', today())->count();

        // Répartition par code couleur
        $parCouleur = Passage::whereDate('date_arrivee', today())
            ->whereNotNull('triage_couleur')
            ->groupBy('triage_couleur')
            ->selectRaw('triage_couleur, count(*) as total')
            ->get();

        // Patients en attente de triage
        $enAttenteTriage = Passage::where('statut', 'en_attente_triage')->count();

        // Patients en attente médecin
        $enAttenteMedecin = Passage::where('statut', 'en_attente_medecin')->count();

        // Patients en consultation
        $enConsultation = Passage::where('statut', 'en_consultation')->count();

        // Patients sortis aujourd'hui
        $sortisAujourdhui = Passage::whereDate('date_sortie', today())
            ->where('statut', 'sorti')
            ->count();

        // Nombre total de patients
        $totalPatients = Patient::count();

        // Nombre total d'utilisateurs
        $totalUtilisateurs = User::count();

        return response()->json([
            'patients_aujourdhui' => $patientsAujourdhui,
            'par_couleur' => $parCouleur,
            'en_attente_triage' => $enAttenteTriage,
            'en_attente_medecin' => $enAttenteMedecin,
            'en_consultation' => $enConsultation,
            'sortis_aujourdhui' => $sortisAujourdhui,
            'total_patients' => $totalPatients,
            'total_utilisateurs' => $totalUtilisateurs
        ]);
    }
}