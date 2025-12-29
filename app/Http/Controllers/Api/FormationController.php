<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FormationController extends Controller
{
    public function search(Request $request)
    {
        $query = Formation::with(['formateur.user', 'structure.user'])
            ->where('status', 'valide');

        if ($request->has('domaine')) {
            $query->where('domaine', 'like', '%' . $request->domaine . '%');
        }

        if ($request->has('niveau')) {
            $query->where('niveau', $request->niveau);
        }

        if ($request->has('type_formation')) {
            $query->where('type_formation', $request->type_formation);
        }

        if ($request->has('lieu')) {
            $query->where('lieu', 'like', '%' . $request->lieu . '%');
        }

        if ($request->has('certificat_delivre')) {
            $query->where('certificat_delivre', $request->certificat_delivre);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                    ->orWhere('domaine', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $formations = $query->paginate(20);

        return response()->json($formations);
    }

    public function featured()
    {
        $formations = Formation::with(['formateur.user', 'structure.user'])
            ->where('status', 'valide')
            ->where('is_featured', true)
            ->where('featured_until', '>', now())
            ->orderBy('featured_until', 'desc')
            ->get();

        return response()->json($formations);
    }

    public function show($id)
    {
        $formation = Formation::with(['formateur.user', 'structure.user', 'inscriptions'])
            ->findOrFail($id);

        $formation->incrementVues();

        return response()->json(['data' => $formation]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:255',
            'domaine' => 'required|string|max:255',
            'description' => 'required|string',
            'objectifs' => 'nullable|string',
            'prerequis' => 'nullable|string',
            'programme' => 'nullable|string',
            'niveau' => 'required|in:debutant,intermediaire,avance,tous',
            'type_formation' => 'required|in:presentiel,en_ligne,hybride',
            'duree' => 'required|string|max:100',
            'periode' => 'nullable|string|max:100',
            'lieu' => 'nullable|string|max:255',
            'tarif_indicatif' => 'required|string|max:100',
            'certificat_delivre' => 'boolean',
            'image' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $data = $request->all();
        $data['status'] = 'en_attente';

        if ($user->role === 'formateur') {
            $data['formateur_id'] = $user->formateur->id;
        } elseif ($user->role === 'structure') {
            $data['structure_id'] = $user->structure->id;
        }

        $formation = Formation::create($data);

        return response()->json([
            'message' => 'Formation créée avec succès. En attente de validation.',
            'formation' => $formation
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $formation = Formation::findOrFail($id);

        $user = $request->user();
        $isOwner = ($formation->formateur_id && $formation->formateur->user_id === $user->id) ||
            ($formation->structure_id && $formation->structure->user_id === $user->id);

        if (!$isOwner) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validator = Validator::make($request->all(), [
            'titre' => 'sometimes|required|string|max:255',
            'domaine' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'niveau' => 'sometimes|required|in:debutant,intermediaire,avance,tous',
            'type_formation' => 'sometimes|required|in:presentiel,en_ligne,hybride',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $formation->update($request->except(['formateur_id', 'structure_id']));
        $formation->update(['status' => 'en_attente']);

        return response()->json([
            'message' => 'Formation mise à jour. En attente de validation.',
            'formation' => $formation
        ]);
    }

    public function destroy($id, Request $request)
    {
        $formation = Formation::findOrFail($id);

        $user = $request->user();
        $isOwner = ($formation->formateur_id && $formation->formateur->user_id === $user->id) ||
            ($formation->structure_id && $formation->structure->user_id === $user->id);

        if (!$isOwner) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $formation->delete();

        return response()->json(['message' => 'Formation supprimée']);
    }

    public function archive($id, Request $request)
    {
        $formation = Formation::findOrFail($id);

        $user = $request->user();
        $isOwner = ($formation->formateur_id && $formation->formateur->user_id === $user->id) ||
            ($formation->structure_id && $formation->structure->user_id === $user->id);

        if (!$isOwner) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $formation->update(['status' => 'archive']);

        return response()->json(['message' => 'Formation archivée']);
    }
}
