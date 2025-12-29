<?php

namespace App\Http\Controllers\Api\Structure;

use App\Http\Controllers\Controller;
use App\Models\DemandeMiseEnAvant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StructureController extends Controller
{
    public function profile(Request $request)
    {
        $structure = $request->user()->structure->load('user');

        return response()->json($structure);
    }

    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20|unique:users,phone,' . $request->user()->id,
            'bio' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'nom_structure' => 'sometimes|string|max:255',
            'type_structure' => 'sometimes|in:centre_formation,ecole_privee,autre',
            'numero_agrement' => 'nullable|string',
            'annee_creation' => 'nullable|integer',
            'domaines' => 'sometimes|array',
            'nombre_formateurs' => 'nullable|integer',
            'equipements' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $request->user()->update($request->only(['name', 'phone', 'bio', 'address', 'city']));

        $request->user()->structure->update($request->only([
            'nom_structure',
            'type_structure',
            'numero_agrement',
            'annee_creation',
            'domaines',
            'nombre_formateurs',
            'equipements'
        ]));

        return response()->json([
            'message' => 'Profil mis à jour',
            'structure' => $request->user()->structure->load('user')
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

    public function myFormations(Request $request)
    {
        $formations = $request->user()->structure->formations()
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($formations);
    }

    public function myInscriptions(Request $request)
    {
        $inscriptions = $request->user()->structure->inscriptions()
            ->with(['apprenant.user', 'formation'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($inscriptions);
    }

    public function requestMiseEnAvant(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type_mise_en_avant' => 'required|in:profil,formation',
            'formation_id' => 'required_if:type_mise_en_avant,formation',
            'duree_jours' => 'required|integer|min:1|max:90',
            'justification' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $demande = DemandeMiseEnAvant::create([
            'demandeur_type' => 'structure',
            'demandeur_id' => $request->user()->structure->id,
            'type_mise_en_avant' => $request->type_mise_en_avant,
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
        $demandes = DemandeMiseEnAvant::where('demandeur_type', 'structure')
            ->where('demandeur_id', $request->user()->structure->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($demandes);
    }

    public function statistics(Request $request)
    {
        $structure = $request->user()->structure;

        $stats = [
            'nombre_formations' => $structure->formations()->count(),
            'nombre_inscriptions_total' => $structure->inscriptions()->count(),
            'inscriptions_en_attente' => $structure->inscriptions()->where('status', 'en_attente')->count(),
            'inscriptions_acceptees' => $structure->inscriptions()->where('status', 'acceptee')->count(),
            'inscriptions_terminees' => $structure->inscriptions()->where('status', 'terminee')->count(),
            'note_moyenne' => $structure->note_moyenne,
            'nombre_avis' => $structure->nombre_avis,
        ];

        return response()->json($stats);
    }

    public function myAvis(Request $request)
    {
        $structureId = $request->user()->structure->id;

        $avis = \App\Models\Avis::where('cible_id', $structureId)
            ->where('type_avis', 'formation')
            ->where('status', 'valide')
            ->with(['apprenant.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($avis);
    }
}
