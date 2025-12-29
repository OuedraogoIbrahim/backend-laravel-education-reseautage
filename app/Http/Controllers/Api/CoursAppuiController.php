<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CoursAppui;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class CoursAppuiController extends Controller
{
    public function search(Request $request)
    {
        $query = CoursAppui::with(['formateur.user'])
            ->where('status', 'valide');

        // Filtres
        if ($request->has('matiere')) {
            $query->where('matiere', 'like', '%' . $request->matiere . '%');
        }

        if ($request->has('niveau')) {
            $query->where('niveau', $request->niveau);
        }

        if ($request->has('type_cours')) {
            $query->whereJsonContains('type_cours', $request->type_cours);
        }

        if ($request->has('zone')) {
            $query->where('zone_intervention', 'like', '%' . $request->zone . '%');
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                    ->orWhere('matiere', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Tri
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $coursAppuis = $query->paginate(20);

        return response()->json($coursAppuis);
    }

    public function featured()
    {
        $coursAppuis = CoursAppui::with(['formateur.user'])
            ->where('status', 'valide')
            ->where('is_featured', true)
            ->where('featured_until', '>', now())
            ->orderBy('featured_until', 'desc')
            ->get();

        return response()->json($coursAppuis);
    }

    public function show($id)
    {
        $coursAppui = CoursAppui::with(['formateur.user', 'inscriptions'])
            ->findOrFail($id);

        // Incrémenter les vues
        $coursAppui->incrementVues();

        return response()->json(['data' => $coursAppui]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:255',
            'matiere' => 'required|string|max:255',
            'niveau' => 'required|in:primaire,college,lycee,superieur',
            'classe_cible' => 'nullable|string|max:100',
            'description' => 'required|string',
            'type_cours' => 'required|array',
            'type_cours.*' => 'in:individuel,groupe,en_ligne',
            'tarif_indicatif' => 'required|string|max:100',
            'zone_intervention' => 'nullable|string|max:255',
            'image' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $formateur = $request->user()->formateur;

        $coursAppui = CoursAppui::create([
            'formateur_id' => $formateur->id,
            'titre' => $request->titre,
            'matiere' => $request->matiere,
            'niveau' => $request->niveau,
            'classe_cible' => $request->classe_cible,
            'description' => $request->description,
            'type_cours' => $request->type_cours,
            'tarif_indicatif' => $request->tarif_indicatif,
            'zone_intervention' => $request->zone_intervention,
            'image' => $request->image,
            'status' => 'en_attente',
        ]);

        return response()->json([
            'message' => 'Cours d\'appui créé avec succès. En attente de validation.',
            'cours_appui' => $coursAppui
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $coursAppui = CoursAppui::findOrFail($id);

        // Vérifier que c'est bien le formateur propriétaire
        if ($coursAppui->formateur->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validator = Validator::make($request->all(), [
            'titre' => 'sometimes|required|string|max:255',
            'matiere' => 'sometimes|required|string|max:255',
            'niveau' => 'sometimes|required|in:primaire,college,lycee,superieur',
            'classe_cible' => 'nullable|string|max:100',
            'description' => 'sometimes|required|string',
            'type_cours' => 'sometimes|required|array',
            'type_cours.*' => 'in:individuel,groupe,en_ligne',
            'tarif_indicatif' => 'sometimes|required|string|max:100',
            'zone_intervention' => 'nullable|string|max:255',
            'image' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $coursAppui->update($request->only([
            'titre',
            'matiere',
            'niveau',
            'classe_cible',
            'description',
            'type_cours',
            'tarif_indicatif',
            'zone_intervention',
            'image'
        ]));

        // Repasser en attente de validation si modifié
        $coursAppui->update(['status' => 'en_attente']);

        return response()->json([
            'message' => 'Cours d\'appui mis à jour. En attente de validation.',
            'cours_appui' => $coursAppui
        ]);
    }

    public function destroy($id, Request $request)
    {
        $coursAppui = CoursAppui::findOrFail($id);

        if ($coursAppui->formateur->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $coursAppui->delete();

        return response()->json(['message' => 'Cours d\'appui supprimé']);
    }

    public function archive($id, Request $request)
    {
        $coursAppui = CoursAppui::findOrFail($id);

        if ($coursAppui->formateur->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $coursAppui->update(['status' => 'archive']);

        return response()->json(['message' => 'Cours d\'appui archivé']);
    }
}
