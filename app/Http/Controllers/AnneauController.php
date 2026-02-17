<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anneau;

class AnneauController extends Controller
{
    public function index()
    {
        $anneaux = Anneau::with('service', 'details')->get();

        return response()->json([
            'success' => true,
            'data' => $anneaux
        ]);
    }

    public function show(int $id)
    {
        $anneau = Anneau::with('service', 'details')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $anneau
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom_anneau' => 'required|string|max:255',
            'id_service' => 'required|exists:services,id',
        ]);

        $anneau = Anneau::create($data);

        return response()->json([
            'success' => true,
            'data' => $anneau
        ]);
    }

    public function update(Request $request, int $id)
    {
        $anneau = Anneau::findOrFail($id);

        $data = $request->validate([
            'nom_anneau' => 'sometimes|string|max:255',
            'id_service' => 'sometimes|exists:services,id',
        ]);

        $anneau->update($data);

        return response()->json([
            'success' => true,
            'data' => $anneau
        ]);
    }

    public function destroy(int $id)
    {
        $anneau = Anneau::findOrFail($id);

        if ($anneau->details()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Impossible de supprimer : anneau déjà utilisé.'
            ], 400);
        }

        $anneau->delete();

        return response()->json([
            'success' => true,
            'message' => 'Anneau supprimé avec succès'
        ]);
    }
}
