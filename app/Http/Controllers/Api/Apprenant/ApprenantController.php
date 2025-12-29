<?php

namespace App\Http\Controllers\Api\Apprenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ApprenantController extends Controller
{
    public function profile(Request $request)
    {
        $apprenant = $request->user()->apprenant->load('user');

        return response()->json($apprenant);
    }

    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20|unique:users,phone,' . $request->user()->id,
            'bio' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'niveau_etude' => 'sometimes|in:primaire,college,lycee,superieur,professionnel,autre',
            'domaines_interet' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $request->user()->update($request->only(['name', 'phone', 'bio', 'address', 'city']));

        $request->user()->apprenant->update($request->only(['niveau_etude', 'domaines_interet']));

        return response()->json([
            'message' => 'Profil mis à jour',
            'apprenant' => $request->user()->apprenant->load('user')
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

    public function myInscriptions(Request $request)
    {
        $inscriptions = $request->user()->apprenant->inscriptions()
            ->with(['formateur.user', 'structure.user', 'coursAppui', 'formation'])
            ->orderBy('created_at', 'desc')
            ->get();

        Log::info($inscriptions);
        return response()->json($inscriptions);
    }

    public function myAvis(Request $request)
    {
        $avis = $request->user()->apprenant->avis()
            ->with(['inscription'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($avis);
    }
}
