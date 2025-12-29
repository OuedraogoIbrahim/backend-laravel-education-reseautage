<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use App\Models\CoursAppui;
use App\Models\Formation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AvisController extends Controller
{
    /**
     * Créer un avis pour un cours d'appui ou une formation
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'avisable_type' => 'required|in:cours_appui,formation',
            'avisable_id' => 'required|integer',
            'note' => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $apprenant = $request->user()->apprenant;

        // Déterminer le modèle cible
        $avisableType = $request->avisable_type === 'cours_appui'
            ? CoursAppui::class
            : Formation::class;

        // Vérifier que la cible existe
        $avisable = $avisableType::find($request->avisable_id);
        if (!$avisable) {
            return response()->json(['message' => 'Cours ou formation introuvable'], 404);
        }

        // Vérifier qu'il n'a pas déjà laissé un avis pour cette cible
        $existingAvis = Avis::where('apprenant_id', $apprenant->id)
            ->where('avisable_type', $avisableType)
            ->where('avisable_id', $request->avisable_id)
            ->first();

        if ($existingAvis) {
            return response()->json(['message' => 'Vous avez déjà laissé un avis pour ce cours/formation'], 400);
        }

        $avis = Avis::create([
            'apprenant_id' => $apprenant->id,
            'avisable_type' => $avisableType,
            'avisable_id' => $request->avisable_id,
            'note' => $request->note,
            'commentaire' => $request->commentaire,
        ]);

        // Mettre à jour la note moyenne et le nombre d'avis
        $this->updateNoteMoyenne($avisable);

        $avis->load('apprenant.user');

        return response()->json([
            'success' => true,
            'message' => 'Avis ajouté avec succès',
            'data' => $avis
        ], 201);
    }

    /**
     * Modifier un avis existant
     */
    public function update(Request $request, $id)
    {
        $avis = Avis::findOrFail($id);

        if ($avis->apprenant->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validator = Validator::make($request->all(), [
            'note' => 'sometimes|required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $avis->update($request->only(['note', 'commentaire']));

        // Mettre à jour la note moyenne
        $this->updateNoteMoyenne($avis->avisable);

        $avis->load('apprenant.user');

        return response()->json([
            'success' => true,
            'message' => 'Avis modifié avec succès',
            'data' => $avis
        ]);
    }

    /**
     * Supprimer un avis
     */
    public function destroy($id, Request $request)
    {
        $avis = Avis::findOrFail($id);

        if ($avis->apprenant->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $avisable = $avis->avisable;
        $avis->delete();

        // Mettre à jour la note moyenne
        $this->updateNoteMoyenne($avisable);

        return response()->json([
            'success' => true,
            'message' => 'Avis supprimé'
        ]);
    }

    /**
     * Mettre à jour la note moyenne du formateur ou de la structure
     */
    private function updateNoteMoyenne($avisable)
    {
        if ($avisable instanceof CoursAppui) {
            $formateur = $avisable->formateur;
            $coursAppuisIds = $formateur->coursAppuis->pluck('id');

            $stats = Avis::where('avisable_type', CoursAppui::class)
                ->whereIn('avisable_id', $coursAppuisIds)
                ->selectRaw('AVG(note) as moyenne, COUNT(*) as total')
                ->first();

            $formateur->update([
                'note_moyenne' => $stats->moyenne ?? 0,
                'nombre_avis' => $stats->total ?? 0,
            ]);
        } elseif ($avisable instanceof Formation) {
            if ($avisable->structure_id) {
                $structure = $avisable->structure;
                $formationsIds = $structure->formations->pluck('id');

                $stats = Avis::where('avisable_type', Formation::class)
                    ->whereIn('avisable_id', $formationsIds)
                    ->selectRaw('AVG(note) as moyenne, COUNT(*) as total')
                    ->first();

                $structure->update([
                    'note_moyenne' => $stats->moyenne ?? 0,
                    'nombre_avis' => $stats->total ?? 0,
                ]);
            }
        }
    }
}
