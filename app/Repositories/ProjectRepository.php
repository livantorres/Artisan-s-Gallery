<?php

namespace App\Repositories;

use App\Models\Project;
use App\Models\User;
use App\Interfaces\ProjectRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class ProjectRepository implements ProjectRepositoryInterface
{
    /**
     * Obtener todos los proyectos publicados con paginación
     */
    public function getAllProjects(int $perPage = 10): LengthAwarePaginator
    {
        return Project::with('user')
            ->published()
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Obtener proyectos de un usuario específico
     */
    public function getUserProjects(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return Project::where('user_id', $userId)
            ->published()
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Buscar proyectos por término de búsqueda
     */
    public function searchProjects(string $query, int $perPage = 10): LengthAwarePaginator
    {
        return Project::with('user')
            ->published()
            ->search($query)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Obtener proyectos por categoría
     */
    public function getProjectsByCategory(string $category, int $perPage = 10): LengthAwarePaginator
    {
        return Project::with('user')
            ->published()
            ->where('category', $category)
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Encontrar proyecto por ID
     */
    public function findProjectById(int $projectId): ?Project
    {
        return Project::with('user')->find($projectId);
    }

    /**
     * Encontrar proyecto por slug y username
     */
    public function findProjectBySlugAndUsername(string $slug, string $username): ?Project
    {
        return Project::with('user')
            ->whereHas('user', function ($query) use ($username) {
                $query->where('username', $username);
            })
            ->where('slug', $slug)
            ->published()
            ->first();
    }

    /**
     * Obtener proyectos populares (más vistos)
     */
    public function getPopularProjects(int $limit = 6): Collection
    {
        return Project::with('user')
            ->published()
            ->orderBy('view_count', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Obtener proyectos recientes
     */
    public function getRecentProjects(int $limit = 6): Collection
    {
        return Project::with('user')
            ->published()
            ->latest()
            ->limit($limit)
            ->get();
    }

    /**
     * Crear nuevo proyecto
     */
    public function createProject(array $projectDetails): Project
    {
        return Project::create($projectDetails);
    }

    /**
     * Actualizar proyecto existente
     */
    public function updateProject(int $projectId, array $newDetails): bool
    {
        $project = Project::find($projectId);
        
        if (!$project) {
            return false;
        }

        return $project->update($newDetails);
    }

    /**
     * Eliminar proyecto
     */
    public function deleteProject(int $projectId): bool
    {
        $project = Project::find($projectId);
        
        if (!$project) {
            return false;
        }

        return $project->delete();
    }

    /**
     * Incrementar contador de vistas del proyecto
     */
    public function incrementProjectViews(int $projectId): bool
    {
        $project = Project::find($projectId);
        
        if (!$project) {
            return false;
        }

        return $project->increment('view_count');
    }

    /**
     * Obtener estadísticas de proyectos del usuario
     */
    public function getUserProjectStats(int $userId): array
    {
        $totalProjects = Project::where('user_id', $userId)->count();
        $publishedProjects = Project::where('user_id', $userId)->published()->count();
        $totalViews = Project::where('user_id', $userId)->sum('view_count');
        
        $projectsByCategory = Project::where('user_id', $userId)
            ->published()
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->get()
            ->pluck('count', 'category')
            ->toArray();

        return [
            'total_projects' => $totalProjects,
            'published_projects' => $publishedProjects,
            'draft_projects' => $totalProjects - $publishedProjects,
            'total_views' => $totalViews,
            'projects_by_category' => $projectsByCategory,
        ];
    }

    /**
     * Obtener proyectos relacionados por categoría
     */
    public function getRelatedProjects(Project $project, int $limit = 4): Collection
    {
        return Project::with('user')
            ->published()
            ->where('category', $project->category)
            ->where('id', '!=', $project->id)
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }
}