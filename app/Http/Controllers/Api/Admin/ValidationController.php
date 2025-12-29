<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoursAppui;
use App\Models\Formation;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ValidationController extends Controller
{
    public function pendingCoursAppuis(Request $request)
    {
        $coursAppuis = CoursAppui::with(['formateur.user'])
            ->where('status', 'en_attente')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        Log::info($coursAppuis);

        return response()->json($coursAppuis);
    }

    public function pendingFormations(Request $request)
    {
        $formations = Formation::with(['formateur.user', 'structure.user'])
            ->where('status', 'en_attente')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($formations);
    }

    public function showCoursAppui($id)
    {
        $coursAppui = CoursAppui::with(['formateur.user'])
            ->where('id', $id)
            ->where('status', 'en_attente')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $coursAppui
        ]);
    }

    public function showFormation($id)
    {
        $formation = Formation::with(['formateur.user', 'structure.user'])
            ->where('id', $id)
            ->where('status', 'en_attente')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $formation
        ]);
    }

    public function validateCoursAppui(Request $request, $id)
    {
        $coursAppui = CoursAppui::findOrFail($id);

        $coursAppui->update([
            'status' => 'valide',
            'validated_by' => $request->user()->id,
            'validated_at' => now(),
        ]);

        // Notification au formateur
        Notification::create([
            'user_id' => $coursAppui->formateur->user_id,
            'type' => 'cours_valide',
            'titre' => 'Cours d\'appui validé',
            'message' => 'Votre cours "' . $coursAppui->titre . '" a été validé et est maintenant visible.',
            'data' => ['cours_appui_id' => $coursAppui->id],
        ]);

        return response()->json([
            'message' => 'Cours d\'appui validé',
            'cours_appui' => $coursAppui
        ]);
    }

    public function rejectCoursAppui(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'motif_rejet' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $coursAppui = CoursAppui::findOrFail($id);

        $coursAppui->update([
            'status' => 'rejete',
            'motif_rejet' => $request->motif_rejet,
            'validated_by' => $request->user()->id,
            'validated_at' => now(),
        ]);

        // Notification au formateur
        Notification::create([
            'user_id' => $coursAppui->formateur->user_id,
            'type' => 'cours_rejete',
            'titre' => 'Cours d\'appui rejeté',
            'message' => 'Votre cours "' . $coursAppui->titre . '" a été rejeté. Motif: ' . $request->motif_rejet,
            'data' => ['cours_appui_id' => $coursAppui->id],
        ]);

        return response()->json([
            'message' => 'Cours d\'appui rejeté',
            'cours_appui' => $coursAppui
        ]);
    }

    public function validateFormation(Request $request, $id)
    {
        $formation = Formation::findOrFail($id);

        $formation->update([
            'status' => 'valide',
            'validated_by' => $request->user()->id,
            'validated_at' => now(),
        ]);

        // Notification au propriétaire
        $userId = $formation->formateur_id
            ? $formation->formateur->user_id
            : $formation->structure->user_id;

        Notification::create([
            'user_id' => $userId,
            'type' => 'formation_validee',
            'titre' => 'Formation validée',
            'message' => 'Votre formation "' . $formation->titre . '" a été validée et est maintenant visible.',
            'data' => ['formation_id' => $formation->id],
        ]);

        return response()->json([
            'message' => 'Formation validée',
            'formation' => $formation
        ]);
    }

    public function rejectFormation(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'motif_rejet' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $formation = Formation::findOrFail($id);

        $formation->update([
            'status' => 'rejete',
            'motif_rejet' => $request->motif_rejet,
            'validated_by' => $request->user()->id,
            'validated_at' => now(),
        ]);

        // Notification au propriétaire
        $userId = $formation->formateur_id
            ? $formation->formateur->user_id
            : $formation->structure->user_id;

        Notification::create([
            'user_id' => $userId,
            'type' => 'formation_rejetee',
            'titre' => 'Formation rejetée',
            'message' => 'Votre formation "' . $formation->titre . '" a été rejetée. Motif: ' . $request->motif_rejet,
            'data' => ['formation_id' => $formation->id],
        ]);

        return response()->json([
            'message' => 'Formation rejetée',
            'formation' => $formation
        ]);
    }
}
