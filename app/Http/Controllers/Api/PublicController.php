<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CoursAppui;
use App\Models\Formation;
use App\Models\Formateur;
use App\Models\Structure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PublicController extends Controller
{
    /**
     * Transformer un cours d'appui pour s'assurer que les champs JSON sont des tableaux
     */
    private function transformCoursAppui($cours)
    {
        if (is_string($cours->type_cours)) {
            $cours->type_cours = json_decode($cours->type_cours);
        }

        if ($cours->formateur) {
            if (is_string($cours->formateur->specialites)) {
                $cours->formateur->specialites = json_decode($cours->formateur->specialites);
            }
            if (is_string($cours->formateur->diplomes)) {
                $cours->formateur->diplomes = json_decode($cours->formateur->diplomes);
            }
            if (is_string($cours->formateur->type_cours)) {
                $cours->formateur->type_cours = json_decode($cours->formateur->type_cours);
            }
        }

        return $cours;
    }

    /**
     * Transformer une formation pour s'assurer que les champs JSON sont des tableaux
     */
    private function transformFormation($formation)
    {
        if ($formation->structure) {
            if (is_string($formation->structure->domaines_intervention)) {
                $formation->structure->domaines_intervention = json_decode($formation->structure->domaines_intervention);
            }
            if (is_string($formation->structure->certifications)) {
                $formation->structure->certifications = json_decode($formation->structure->certifications);
            }
        }

        return $formation;
    }

    /**
     * Rechercher des cours d'appui (accessible sans authentification)
     */
    public function searchCoursAppuis(Request $request)
    {
        $query = CoursAppui::with(['formateur.user'])
            ->where('status', 'valide');

        // Filtres de recherche
        if ($request->has('matiere')) {
            $query->where('matiere', 'like', '%' . $request->matiere . '%');
        }

        if ($request->has('niveau')) {
            $query->where('niveau', $request->niveau);
        }

        if ($request->has('type_cours')) {
            $query->where('type_cours', $request->type_cours);
        }

        if ($request->has('ville')) {
            $query->where('ville', 'like', '%' . $request->ville . '%');
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('titre', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('matiere', 'like', '%' . $search . '%');
            });
        }

        // Tri
        $query->orderBy('created_at', 'desc');

        // Pagination
        $perPage = $request->input('per_page', 10);
        $coursAppuis = $query->paginate($perPage);

        // Transformer les données
        $data = collect($coursAppuis->items())->map(function ($cours) {
            return $this->transformCoursAppui($cours);
        })->toArray();

        return response()->json([
            'success' => true,
            'data' => $data,
            'pagination' => [
                'total' => $coursAppuis->total(),
                'per_page' => $coursAppuis->perPage(),
                'current_page' => $coursAppuis->currentPage(),
                'last_page' => $coursAppuis->lastPage(),
                'from' => $coursAppuis->firstItem(),
                'to' => $coursAppuis->lastItem(),
            ]
        ]);
    }

    /**
     * Rechercher des formations (accessible sans authentification)
     */
    public function searchFormations(Request $request)
    {
        $query = Formation::with(['structure.user' , 'formateur.user'])
            ->where('status', 'valide');

        // Filtres de recherche
        if ($request->has('domaine')) {
            $query->where('domaine', 'like', '%' . $request->domaine . '%');
        }

        if ($request->has('niveau')) {
            $query->where('niveau', $request->niveau);
        }

        if ($request->has('type_formation')) {
            $query->where('type_formation', $request->type_formation);
        }

        if ($request->has('ville')) {
            $query->where('ville', 'like', '%' . $request->ville . '%');
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('titre', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('domaine', 'like', '%' . $search . '%');
            });
        }

        // Tri
        $query->orderBy('created_at', 'desc');

        // Pagination
        $perPage = $request->input('per_page', 10);
        $formations = $query->paginate($perPage);

        // Transformer les données
        $data = collect($formations->items())->map(function ($formation) {
            return $this->transformFormation($formation);
        })->toArray();

        return response()->json([
            'success' => true,
            'data' => $data,
            'pagination' => [
                'total' => $formations->total(),
                'per_page' => $formations->perPage(),
                'current_page' => $formations->currentPage(),
                'last_page' => $formations->lastPage(),
                'from' => $formations->firstItem(),
                'to' => $formations->lastItem(),
            ]
        ]);
    }

    /**
     * Obtenir les cours d'appui mis en avant
     */
    public function featuredCoursAppuis()
    {
        $coursAppuis = CoursAppui::with(['formateur.user'])
            ->where('status', 'valide')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // Transformer les données
        $data = $coursAppuis->map(function ($cours) {
            return $this->transformCoursAppui($cours);
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Obtenir les formations mises en avant
     */
    public function featuredFormations()
    {
        $formations = Formation::with(['structure.user'])
            ->where('status', 'valide')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // Transformer les données
        $data = $formations->map(function ($formation) {
            return $this->transformFormation($formation);
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Obtenir le détail d'un cours d'appui
     */
    public function showCoursAppui($id)
    {
        $coursAppui = CoursAppui::with(['formateur.user', 'avis.apprenant.user'])
            ->where('id', $id)
            ->where('status', 'valide')
            ->firstOrFail();

        Log::info($coursAppui);
        return response()->json([
            'success' => true,
            'data' => $this->transformCoursAppui($coursAppui)
        ]);
    }

    /**
     * Obtenir le détail d'une formation
     */
    public function showFormation($id)
    {
        $formation = Formation::with(['structure.user', 'formateur.user', 'avis.apprenant.user'])
            ->where('id', $id)
            ->where('status', 'valide')
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => $this->transformFormation($formation)
        ]);
    }

    /**
     * Obtenir le détail d'un formateur (public)
     */
    public function showFormateur($id)
    {
        $formateur = Formateur::with(['user', 'coursAppuis' => function ($query) {
            $query->where('status', 'valide')->orderBy('created_at', 'desc')->limit(6);
        }])->findOrFail($id);

        // Transformer les champs JSON
        if (is_string($formateur->specialites)) {
            $formateur->specialites = json_decode($formateur->specialites);
        }
        if (is_string($formateur->diplomes)) {
            $formateur->diplomes = json_decode($formateur->diplomes);
        }
        if (is_string($formateur->type_cours)) {
            $formateur->type_cours = json_decode($formateur->type_cours);
        }

        // Transformer les cours
        $formateur->coursAppuis->transform(function ($cours) {
            return $this->transformCoursAppui($cours);
        });

        return response()->json([
            'success' => true,
            'data' => $formateur
        ]);
    }

    /**
     * Obtenir le détail d'une structure (public)
     */
    public function showStructure($id)
    {
        $structure = Structure::with(['user', 'formations' => function ($query) {
            $query->where('status', 'valide')->orderBy('created_at', 'desc')->limit(6);
        }])->findOrFail($id);

        // Transformer les champs JSON
        if (is_string($structure->domaines_intervention)) {
            $structure->domaines_intervention = json_decode($structure->domaines_intervention);
        }
        if (is_string($structure->certifications)) {
            $structure->certifications = json_decode($structure->certifications);
        }

        // Transformer les formations
        $structure->formations->transform(function ($formation) {
            return $this->transformFormation($formation);
        });

        return response()->json([
            'success' => true,
            'data' => $structure
        ]);
    }
}
