<?php

namespace App\Http\Controllers\Api\Formateur;

use App\Http\Controllers\Controller;
use App\Models\DemandeMiseEnAvant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class FormateurController extends Controller
{
    public function profile(Request $request)
    {
        $formateur = $request->user()->formateur->load('user');

        return response()->json($formateur);
    }

    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20|unique:users,phone,' . $request->user()->id,
            'bio' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'specialites' => 'sometimes|array',
            'experience_years' => 'sometimes|integer|min:0',
            'diplomes' => 'nullable|array',
            'disponibilites' => 'nullable|string',
            'type_cours' => 'sometimes|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $request->user()->update($request->only(['name', 'phone', 'bio', 'address', 'city']));

        $request->user()->formateur->update($request->only([
            'specialites',
            'experience_years',
            'diplomes',
            'disponibilites',
            'type_cours'
        ]));

        return response()->json([
            'message' => 'Profil mis à jour',
            'formateur' => $request->user()->formateur->load('user')
        ]);
    }

    public function uploadPhoto(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'profile_photo' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $request->user()->update(['profile_photo' => $request->profile_photo]);

        return response()->json(['message' => 'Photo mise à jour']);
    }

    public function myCoursAppuis(Request $request)
    {
        $coursAppuis = $request->user()->formateur->coursAppuis()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($coursAppuis);
    }

    public function myFormations(Request $request)
    {
        $formations = $request->user()->formateur->formations()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($formations);
    }

    public function myInscriptions(Request $request)
    {
        $inscriptions = $request->user()->formateur->inscriptions()
            ->with(['apprenant.user', 'coursAppui', 'formation'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($inscriptions);
    }

    public function requestMiseEnAvant(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type_mise_en_avant' => 'required|in:profil,cours_appui,formation',
            'cours_appui_id' => 'required_if:type_mise_en_avant,cours_appui',
            'formation_id' => 'required_if:type_mise_en_avant,formation',
            'duree_jours' => 'required|integer|min:1|max:90',
            'justification' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $demande = DemandeMiseEnAvant::create([
            'demandeur_type' => 'formateur',
            'demandeur_id' => $request->user()->formateur->id,
            'type_mise_en_avant' => $request->type_mise_en_avant,
            'cours_appui_id' => $request->cours_appui_id,
            'formation_id' => $request->formation_id,
            'duree_jours' => $request->duree_jours,
            'justification' => $request->justification,
            'status' => 'en_attente',
        ]);

        return response()->json([
            'message' => 'Demande de mise en avant envoyée',
            'demande' => $demande
        ], 201);
    }

    public function myMiseEnAvantRequests(Request $request)
    {
        $demandes = DemandeMiseEnAvant::where('demandeur_type', 'formateur')
            ->where('demandeur_id', $request->user()->formateur->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($demandes);
    }

    public function statistics(Request $request)
    {
        $formateur = $request->user()->formateur;

        $stats = [
            'nombre_cours_appuis' => $formateur->coursAppuis()->count(),
            'nombre_formations' => $formateur->formations()->count(),
            'nombre_inscriptions_total' => $formateur->inscriptions()->count(),
            'inscriptions_en_attente' => $formateur->inscriptions()->where('status', 'en_attente')->count(),
            'inscriptions_acceptees' => $formateur->inscriptions()->where('status', 'acceptee')->count(),
            'inscriptions_terminees' => $formateur->inscriptions()->where('status', 'terminee')->count(),
            'note_moyenne' => $formateur->note_moyenne,
            'nombre_avis' => $formateur->nombre_avis,
        ];

        return response()->json($stats);
    }

    public function myAvis(Request $request)
    {
        $formateurId = $request->user()->formateur->id;

        $avis = \App\Models\Avis::where('cible_id', $formateurId)
            ->where('type_avis', 'cours_appui')
            ->where('status', 'valide')
            ->with(['apprenant.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($avis);
    }
}
