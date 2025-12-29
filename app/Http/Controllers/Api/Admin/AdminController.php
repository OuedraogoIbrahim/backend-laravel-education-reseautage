<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Avis;
use App\Models\CoursAppui;
use App\Models\Formation;
use App\Models\Inscription;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'users' => [
                'total' => User::count(),
                'formateurs' => User::where('role', 'formateur')->count(),
                'structures' => User::where('role', 'structure')->count(),
                'apprenants' => User::where('role', 'apprenant')->count(),
                'actifs' => User::where('is_active', true)->count(),
            ],
            'publications' => [
                'cours_appuis_total' => CoursAppui::count(),
                'cours_appuis_en_attente' => CoursAppui::where('status', 'en_attente')->count(),
                'cours_appuis_valides' => CoursAppui::where('status', 'valide')->count(),
                'formations_total' => Formation::count(),
                'formations_en_attente' => Formation::where('status', 'en_attente')->count(),
                'formations_valides' => Formation::where('status', 'valide')->count(),
            ],
            'inscriptions' => [
                'total' => Inscription::count(),
                'en_attente' => Inscription::where('status', 'en_attente')->count(),
                'acceptees' => Inscription::where('status', 'acceptee')->count(),
                'terminees' => Inscription::where('status', 'terminee')->count(),
            ],
            'avis' => [
                'total' => Avis::count(),
                'en_attente' => Avis::where('status', 'en_attente')->count(),
                'valides' => Avis::where('status', 'valide')->count(),
            ],
        ];

        return response()->json($stats);
    }

    public function statistics()
    {
        // Statistiques plus détaillées pour graphiques
        $stats = [
            'inscriptions_par_mois' => Inscription::selectRaw('MONTH(created_at) as mois, COUNT(*) as total')
                ->groupBy('mois')
                ->get(),
            'cours_appuis_populaires' => CoursAppui::where('status', 'valide')
                ->orderBy('nombre_inscriptions', 'desc')
                ->limit(10)
                ->get(),
            'formations_populaires' => Formation::where('status', 'valide')
                ->orderBy('nombre_inscriptions', 'desc')
                ->limit(10)
                ->get(),
        ];

        return response()->json($stats);
    }

    public function listUsers(Request $request)
    {
        $query = User::query()
        ->where('role', '!=', 'admin')
        ->with(['formateur', 'structure', 'apprenant']);

        if ($request->has('role')) {
            $query->where('role', $request->role);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json($users);
    }

    public function showUser($id)
    {
        $user = User::with(['formateur', 'structure', 'apprenant'])->findOrFail($id);

        return response()->json($user);
    }

    public function toggleActiveUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);

        return response()->json([
            'message' => $user->is_active ? 'Utilisateur activé' : 'Utilisateur désactivé',
            'user' => $user
        ]);
    }

    public function toggleVerifiedUser($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_verified' => !$user->is_verified]);

        return response()->json([
            'message' => $user->is_verified ? 'Utilisateur vérifié' : 'Vérification retirée',
            'user' => $user
        ]);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'admin') {
            return response()->json(['message' => 'Impossible de supprimer un admin'], 403);
        }

        $user->delete();

        return response()->json(['message' => 'Utilisateur supprimé']);
    }

    public function pendingAvis(Request $request)
    {
        $avis = Avis::with(['apprenant.user', 'inscription'])
            ->where('status', 'en_attente')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($avis);
    }

    public function validateAvis(Request $request, $id)
    {
        $avis = Avis::findOrFail($id);

        $avis->update([
            'status' => 'valide',
            'validated_by' => $request->user()->id,
            'validated_at' => now(),
        ]);

        // Mettre à jour la note moyenne du formateur/structure
        $this->updateNotesMoyennes($avis);

        return response()->json(['message' => 'Avis validé']);
    }

    public function rejectAvis(Request $request, $id)
    {
        $avis = Avis::findOrFail($id);

        $avis->update([
            'status' => 'rejete',
            'validated_by' => $request->user()->id,
            'validated_at' => now(),
        ]);

        return response()->json(['message' => 'Avis rejeté']);
    }

    private function updateNotesMoyennes($avis)
    {
        if ($avis->type_avis === 'cours_appui') {
            $formateur = \App\Models\Formateur::find($avis->cible_id);
            if ($formateur) {
                $moyennes = Avis::where('cible_id', $avis->cible_id)
                    ->where('type_avis', 'cours_appui')
                    ->where('status', 'valide')
                    ->selectRaw('AVG(note) as moyenne, COUNT(*) as total')
                    ->first();

                $formateur->update([
                    'note_moyenne' => $moyennes->moyenne ?? 0,
                    'nombre_avis' => $moyennes->total ?? 0,
                ]);
            }
        } else {
            $structure = \App\Models\Structure::find($avis->cible_id);
            if ($structure) {
                $moyennes = Avis::where('cible_id', $avis->cible_id)
                    ->where('type_avis', 'formation')
                    ->where('status', 'valide')
                    ->selectRaw('AVG(note) as moyenne, COUNT(*) as total')
                    ->first();

                $structure->update([
                    'note_moyenne' => $moyennes->moyenne ?? 0,
                    'nombre_avis' => $moyennes->total ?? 0,
                ]);
            }
        }
    }
}
