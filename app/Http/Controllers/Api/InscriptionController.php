<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Inscription;
use App\Models\CoursAppui;
use App\Models\Formation;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InscriptionController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type_inscription' => 'required|in:cours_appui,formation',
            'cours_appui_id' => 'required_if:type_inscription,cours_appui|exists:cours_appuis,id',
            'formation_id' => 'required_if:type_inscription,formation|exists:formations,id',
            'message_apprenant' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $apprenant = $request->user()->apprenant;

        // Vérifier s'il existe déjà une inscription en attente ou validée
        $existingInscription = Inscription::where('apprenant_id', $apprenant->id)
            ->whereIn('status', ['en_attente', 'acceptee']);

        if ($request->type_inscription === 'cours_appui') {
            $existingInscription->where('cours_appui_id', $request->cours_appui_id);
        } else {
            $existingInscription->where('formation_id', $request->formation_id);
        }

        if ($existingInscription->exists()) {
            $status = $existingInscription->first()->status;
            $message = $status === 'en_attente' 
                ? 'Vous avez déjà une demande d\'inscription en attente pour ce ' . ($request->type_inscription === 'cours_appui' ? 'cours' : 'formation')
                : 'Vous êtes déjà inscrit à ce ' . ($request->type_inscription === 'cours_appui' ? 'cours' : 'formation');
            
            return response()->json([
                'message' => $message,
                'error' => 'duplicate_inscription'
            ], 409);
        }

        $data = [
            'apprenant_id' => $apprenant->id,
            'type_inscription' => $request->type_inscription,
            'date_inscription' => now(),
            'message_apprenant' => $request->message_apprenant,
            'status' => 'en_attente',
        ];

        if ($request->type_inscription === 'cours_appui') {
            $coursAppui = CoursAppui::findOrFail($request->cours_appui_id);
            $data['cours_appui_id'] = $coursAppui->id;
            $data['formateur_id'] = $coursAppui->formateur_id;

            $destinataire = $coursAppui->formateur->user;
            $sujet = 'cours d\'appui "' . $coursAppui->titre . '"';
        } else {
            $formation = Formation::findOrFail($request->formation_id);
            $data['formation_id'] = $formation->id;

            if ($formation->formateur_id) {
                $data['formateur_id'] = $formation->formateur_id;
                $destinataire = $formation->formateur->user;
            } else {
                $data['structure_id'] = $formation->structure_id;
                $destinataire = $formation->structure->user;
            }

            $sujet = 'formation "' . $formation->titre . '"';
        }

        $inscription = Inscription::create($data);

        // Créer notification pour le formateur/structure
        Notification::create([
            'user_id' => $destinataire->id,
            'type' => 'nouvelle_inscription',
            'titre' => 'Nouvelle inscription',
            'message' => $request->user()->name . ' souhaite s\'inscrire à votre ' . $sujet,
            'data' => ['inscription_id' => $inscription->id],
        ]);

        // Incrémenter le compteur d'inscriptions
        if ($request->type_inscription === 'cours_appui') {
            $coursAppui->increment('nombre_inscriptions');
        } else {
            $formation->increment('nombre_inscriptions');
        }

        return response()->json([
            'message' => 'Inscription envoyée avec succès',
            'inscription' => $inscription->load(['apprenant.user'])
        ], 201);
    }

    public function show($id, Request $request)
    {
        $inscription = Inscription::with([
            'apprenant.user',
            'formateur.user',
            'structure.user',
            'coursAppui',
            'formation'
        ])->findOrFail($id);

        return response()->json($inscription);
    }

    public function accept(Request $request, $id)
    {
        $inscription = Inscription::findOrFail($id);

        $user = $request->user();
        $isOwner = ($inscription->formateur_id && $inscription->formateur->user_id === $user->id) ||
            ($inscription->structure_id && $inscription->structure->user_id === $user->id);

        if (!$isOwner) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validator = Validator::make($request->all(), [
            'reponse_formateur' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $inscription->update([
            'status' => 'acceptee',
            'reponse_formateur' => $request->reponse_formateur,
            'date_reponse' => now(),
        ]);

        // Notification à l'apprenant
        Notification::create([
            'user_id' => $inscription->apprenant->user_id,
            'type' => 'inscription_acceptee',
            'titre' => 'Inscription acceptée',
            'message' => 'Votre inscription a été acceptée ! Contactez ' . $user->name . ' au ' . $user->phone,
            'data' => ['inscription_id' => $inscription->id],
        ]);

        return response()->json([
            'message' => 'Inscription acceptée',
            'inscription' => $inscription
        ]);
    }

    public function refuse(Request $request, $id)
    {
        $inscription = Inscription::findOrFail($id);

        $user = $request->user();
        $isOwner = ($inscription->formateur_id && $inscription->formateur->user_id === $user->id) ||
            ($inscription->structure_id && $inscription->structure->user_id === $user->id);

        if (!$isOwner) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $validator = Validator::make($request->all(), [
            'motif_refus' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $inscription->update([
            'status' => 'refusee',
            'motif_refus' => $request->motif_refus,
            'date_reponse' => now(),
        ]);

        // Notification à l'apprenant
        Notification::create([
            'user_id' => $inscription->apprenant->user_id,
            'type' => 'inscription_refusee',
            'titre' => 'Inscription refusée',
            'message' => 'Votre inscription a été refusée. Motif: ' . $request->motif_refus,
            'data' => ['inscription_id' => $inscription->id],
        ]);

        return response()->json([
            'message' => 'Inscription refusée',
            'inscription' => $inscription
        ]);
    }

    public function terminate(Request $request, $id)
    {
        $inscription = Inscription::findOrFail($id);

        $user = $request->user();
        $isOwner = ($inscription->formateur_id && $inscription->formateur->user_id === $user->id) ||
            ($inscription->structure_id && $inscription->structure->user_id === $user->id);

        if (!$isOwner) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $inscription->update([
            'status' => 'terminee',
            'date_terminee' => now(),
        ]);

        // Notification à l'apprenant pour laisser un avis
        Notification::create([
            'user_id' => $inscription->apprenant->user_id,
            'type' => 'cours_termine',
            'titre' => 'Cours/Formation terminé(e)',
            'message' => 'Laissez un avis sur votre expérience !',
            'data' => ['inscription_id' => $inscription->id],
        ]);

        return response()->json([
            'message' => 'Inscription marquée comme terminée',
            'inscription' => $inscription
        ]);
    }

    public function checkStatus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type_inscription' => 'required|in:cours_appui,formation',
            'cours_appui_id' => 'required_if:type_inscription,cours_appui|exists:cours_appuis,id',
            'formation_id' => 'required_if:type_inscription,formation|exists:formations,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $apprenant = $request->user()->apprenant;

        $query = Inscription::where('apprenant_id', $apprenant->id)
            ->whereIn('status', ['en_attente', 'acceptee']);

        if ($request->type_inscription === 'cours_appui') {
            $query->where('cours_appui_id', $request->cours_appui_id);
        } else {
            $query->where('formation_id', $request->formation_id);
        }

        $inscription = $query->first();

        if ($inscription) {
            return response()->json([
                'has_inscription' => true,
                'status' => $inscription->status,
                'inscription_id' => $inscription->id,
            ]);
        }

        return response()->json([
            'has_inscription' => false,
        ]);
    }

    public function cancel(Request $request, $id)
    {
        $inscription = Inscription::findOrFail($id);

        if ($inscription->apprenant->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        if ($inscription->status !== 'en_attente') {
            return response()->json(['message' => 'Vous ne pouvez annuler qu\'une inscription en attente'], 400);
        }

        $inscription->update(['status' => 'annulee']);

        return response()->json(['message' => 'Inscription annulée']);
    }
}
