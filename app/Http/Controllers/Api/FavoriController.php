<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Favori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FavoriController extends Controller
{
    public function index(Request $request)
    {
        $apprenant = $request->user()->apprenant;

        $favoris = Favori::where('apprenant_id', $apprenant->id)
            ->with(['apprenant'])
            ->get();

        return response()->json($favoris);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'favori_type' => 'required|in:formateur,structure,cours_appui,formation',
            'favori_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $apprenant = $request->user()->apprenant;

        // Vérifier si déjà en favoris
        $exists = Favori::where('apprenant_id', $apprenant->id)
            ->where('favori_type', $request->favori_type)
            ->where('favori_id', $request->favori_id)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Déjà dans vos favoris'], 400);
        }

        $favori = Favori::create([
            'apprenant_id' => $apprenant->id,
            'favori_type' => $request->favori_type,
            'favori_id' => $request->favori_id,
        ]);

        return response()->json([
            'message' => 'Ajouté aux favoris',
            'favori' => $favori
        ], 201);
    }

    public function destroy($id, Request $request)
    {
        $favori = Favori::findOrFail($id);

        if ($favori->apprenant->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $favori->delete();

        return response()->json(['message' => 'Retiré des favoris']);
    }
}
