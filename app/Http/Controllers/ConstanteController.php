<?php

namespace App\Http\Controllers;

use App\Models\Constante;
use Illuminate\Http\Request;

class ConstanteController extends Controller
{
    // Liste des constantes
    public function index()
    {
        $constantes = Constante::with('passage.patient')->get();
        return response()->json($constantes);
    }

    // Créer des constantes
    public function store(Request $request)
    {
        $request->validate([
            'passage_id' => 'required|exists:passages,id',
            'tension' => 'nullable|string',
            'temperature' => 'nullable|numeric',
            'saturation' => 'nullable|integer',
            'pouls' => 'nullable|integer',
            'glycemie' => 'nullable|numeric'
        ]);

        $constante = Constante::create([
            'passage_id' => $request->passage_id,
            'tension' => $request->tension,
            'temperature' => $request->temperature,
            'saturation' => $request->saturation,
            'pouls' => $request->pouls,
            'glycemie' => $request->glycemie,
            'date_mesure' => now()
        ]);

        return response()->json([
            'message' => 'Constantes enregistrées avec succès',
            'constante' => $constante
        ], 201);
    }

    // Détail d'une constante
    public function show($id)
    {
        $constante = Constante::with('passage.patient')->findOrFail($id);
        return response()->json($constante);
    }

    // Modifier des constantes
    public function update(Request $request, $id)
    {
        $constante = Constante::findOrFail($id);
        $constante->update($request->all());

        return response()->json([
            'message' => 'Constantes modifiées avec succès',
            'constante' => $constante
        ]);
    }

    // Supprimer des constantes
    public function destroy($id)
    {
        $constante = Constante::findOrFail($id);
        $constante->delete();

        return response()->json([
            'message' => 'Constantes supprimées avec succès'
        ]);
    }
}