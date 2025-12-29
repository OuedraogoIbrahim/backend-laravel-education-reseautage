<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\DemandeMiseEnAvant;
use App\Models\CoursAppui;
use App\Models\Formation;
use App\Models\Formateur;
use App\Models\Structure;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MiseEnAvantController extends Controller
{
    public function index(Request $request)
    {
        $query = DemandeMiseEnAvant::with(['coursAppui', 'formation', 'traiteur']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $demandes = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json($demandes);
    }

    public function show($id)
    {
        $demande = DemandeMiseEnAvant::with(['coursAppui', 'formation', 'traiteur'])
            ->findOrFail($id);

        return response()->json($demande);
    }

    public function approve(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $demande = DemandeMiseEnAvant::findOrFail($id);

        $demande->update([
            'status' => 'approuvee',
            'traite_par' => $request->user()->id,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
        ]);

        // Activer la mise en avant selon le type
        if ($demande->type_mise_en_avant === 'profil') {
            if ($demande->demandeur_type === 'formateur') {
                $formateur = Formateur::find($demande->demandeur_id);
                $formateur->update([
                    'is_featured' => true,
                    'featured_until' => $request->date_fin,
                ]);
                $userId = $formateur->user_id;
            } else {
                $structure = Structure::find($demande->demandeur_id);
                $structure->update([
                    'is_featured' => true,
                    'featured_until' => $request->date_fin,
                ]);
                $userId = $structure->user_id;
            }
        } elseif ($demande->type_mise_en_avant === 'cours_appui') {
            $coursAppui = CoursAppui::find($demande->cours_appui_id);
            $coursAppui->update([
                'is_featured' => true,
                'featured_until' => $request->date_fin,
            ]);
            $userId = $coursAppui->formateur->user_id;
        } else {
            $formation = Formation::find($demande->formation_id);
            $formation->update([
                'is_featured' => true,
                'featured_until' => $request->date_fin,
            ]);
            $userId = $formation->formateur_id
                ? $formation->formateur->user_id
                : $formation->structure->user_id;
        }

        // Notification
        Notification::create([
            'user_id' => $userId,
            'type' => 'mise_en_avant_approuvee',
            'titre' => 'Mise en avant approuvée',
            'message' => 'Votre demande de mise en avant a été approuvée !',
            'data' => ['demande_id' => $demande->id],
        ]);

        return response()->json([
            'message' => 'Demande de mise en avant approuvée',
            'demande' => $demande
        ]);
    }

    public function reject(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'motif_rejet' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $demande = DemandeMiseEnAvant::findOrFail($id);

        $demande->update([
            'status' => 'rejetee',
            'traite_par' => $request->user()->id,
            'motif_rejet' => $request->motif_rejet,
        ]);

        // Obtenir l'user_id du demandeur
        if ($demande->demandeur_type === 'formateur') {
            $userId = Formateur::find($demande->demandeur_id)->user_id;
        } else {
            $userId = Structure::find($demande->demandeur_id)->user_id;
        }

        // Notification
        Notification::create([
            'user_id' => $userId,
            'type' => 'mise_en_avant_rejetee',
            'titre' => 'Mise en avant rejetée',
            'message' => 'Votre demande de mise en avant a été rejetée. Motif: ' . $request->motif_rejet,
            'data' => ['demande_id' => $demande->id],
        ]);

        return response()->json([
            'message' => 'Demande de mise en avant rejetée',
            'demande' => $demande
        ]);
    }

    public function activeList()
    {
        $data = [
            'formateurs' => Formateur::with('user')
                ->where('is_featured', true)
                ->where('featured_until', '>', now())
                ->get(),
            'structures' => Structure::with('user')
                ->where('is_featured', true)
                ->where('featured_until', '>', now())
                ->get(),
            'cours_appuis' => CoursAppui::with('formateur.user')
                ->where('is_featured', true)
                ->where('featured_until', '>', now())
                ->get(),
            'formations' => Formation::with(['formateur.user', 'structure.user'])
                ->where('is_featured', true)
                ->where('featured_until', '>', now())
                ->get(),
        ];

        return response()->json($data);
    }

    public function deactivate(Request $request, $id)
    {
        $demande = DemandeMiseEnAvant::findOrFail($id);

        // Désactiver la mise en avant
        if ($demande->type_mise_en_avant === 'profil') {
            if ($demande->demandeur_type === 'formateur') {
                $formateur = Formateur::find($demande->demandeur_id);
                $formateur->update(['is_featured' => false, 'featured_until' => null]);
            } else {
                $structure = Structure::find($demande->demandeur_id);
                $structure->update(['is_featured' => false, 'featured_until' => null]);
            }
        } elseif ($demande->type_mise_en_avant === 'cours_appui') {
            $coursAppui = CoursAppui::find($demande->cours_appui_id);
            $coursAppui->update(['is_featured' => false, 'featured_until' => null]);
        } else {
            $formation = Formation::find($demande->formation_id);
            $formation->update(['is_featured' => false, 'featured_until' => null]);
        }

        $demande->update(['date_fin' => now()]);

        return response()->json(['message' => 'Mise en avant désactivée']);
    }
}
