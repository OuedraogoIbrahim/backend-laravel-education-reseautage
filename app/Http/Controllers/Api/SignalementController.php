<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Signalement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SignalementController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'signale_type' => 'required|in:user,cours_appui,formation,avis',
            'signale_id' => 'required|integer',
            'motif' => 'required|in:contenu_inapproprie,arnaque,fausses_infos,autre',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $signalement = Signalement::create([
            'signaleur_id' => $request->user()->id,
            'signale_type' => $request->signale_type,
            'signale_id' => $request->signale_id,
            'motif' => $request->motif,
            'description' => $request->description,
            'status' => 'en_attente',
        ]);

        return response()->json([
            'message' => 'Signalement envoyé avec succès',
            'signalement' => $signalement
        ], 201);
    }

    public function mySignalements(Request $request)
    {
        $signalements = Signalement::where('signaleur_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($signalements);
    }

    // Admin methods
    public function adminIndex(Request $request)
    {
        $query = Signalement::with(['signaleur', 'traiteur']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $signalements = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json($signalements);
    }

    public function adminShow($id)
    {
        $signalement = Signalement::with(['signaleur', 'traiteur'])->findOrFail($id);

        return response()->json($signalement);
    }

    public function treat(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'action_prise' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $signalement = Signalement::findOrFail($id);

        $signalement->update([
            'status' => 'traite',
            'traite_par' => $request->user()->id,
            'action_prise' => $request->action_prise,
        ]);

        return response()->json([
            'message' => 'Signalement traité',
            'signalement' => $signalement
        ]);
    }

    public function rejectSignalement(Request $request, $id)
    {
        $signalement = Signalement::findOrFail($id);

        $signalement->update([
            'status' => 'rejete',
            'traite_par' => $request->user()->id,
            'action_prise' => 'Signalement non fondé',
        ]);

        return response()->json(['message' => 'Signalement rejeté']);
    }
}
