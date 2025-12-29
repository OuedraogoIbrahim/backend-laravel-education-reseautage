<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Formateur;
use App\Models\Structure;
use App\Models\Apprenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => ['required', Rule::in(['formateur', 'structure', 'apprenant'])],
            'profile_photo' => 'nullable|string',
            'bio' => 'nullable|string',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'profile_photo' => $request->profile_photo,
            'bio' => $request->bio,
            'address' => $request->address,
            'city' => $request->city,
        ]);

        // Créer le profil selon le rôle
        if ($request->role === 'formateur') {
            Formateur::create([
                'user_id' => $user->id,
                'specialites' => [],
                'experience_years' => 0,
                'type_cours' => [],
            ]);
        } elseif ($request->role === 'structure') {
            Structure::create([
                'user_id' => $user->id,
                'nom_structure' => $request->name,
                'type_structure' => 'autre',
                'domaines' => [],
            ]);
        } elseif ($request->role === 'apprenant') {
            Apprenant::create([
                'user_id' => $user->id,
                'niveau_etude' => 'autre',
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        // Charger le profil créé
        $profile = null;
        if (in_array($request->role, ['apprenant', 'formateur', 'structure'])) {
            $user->load([$request->role]);
            $profile = $user->{$request->role};
        }

        return response()->json([
            'user' => $user,
            'profile' => $profile,
            'token' => $token,
            'token_type' => 'Bearer',
        ], 201);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Identifiants incorrects'], 401);
        }

        if (!$user->is_active) {
            return response()->json(['message' => 'Votre compte est désactivé'], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        // Charger le profil associé selon le rôle (sauf pour admin)
        $profile = null;
        if (in_array($user->role, ['apprenant', 'formateur', 'structure'])) {
            $user->load([$user->role]);
            $profile = $user->{$user->role};
        }

        return response()->json([
            'user' => $user,
            'profile' => $profile,
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Déconnexion réussie']);
    }

    public function me(Request $request)
    {
        $user = $request->user();

        // Charger le profil associé selon le rôle (sauf pour admin)
        $profile = null;
        if (in_array($user->role, ['apprenant', 'formateur', 'structure'])) {
            $user->load([$user->role]);
            $profile = $user->{$user->role};
        }

        return response()->json([
            'user' => $user,
            'profile' => $profile,
        ]);
    }
}
