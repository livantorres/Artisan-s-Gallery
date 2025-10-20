<?php

namespace App\Interfaces;

use App\Models\Project;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProjectRepositoryInterface
{
    /**
     * Obtener todos los proyectos publicados con paginación
     */
    public function getAllProjects(int $perPage = 10): LengthAwarePaginator;

    /**
     * Obtener proyectos de un usuario específico
     */
    public function getUserProjects(int $userId, int $perPage = 10): LengthAwarePaginator;

    /**
     * Buscar proyectos por término de búsqueda
     */
    public function searchProjects(string $query, int $perPage = 10): LengthAwarePaginator;

    /**
     * Obtener proyectos por categoría
     */
    public function getProjectsByCategory(string $category, int $perPage = 10): LengthAwarePaginator;

    /**
     * Encontrar proyecto por ID
     */
    public function findProjectById(int $projectId): ?Project;

    /**
     * Encontrar proyecto por slug y username
     */
    public function findProjectBySlugAndUsername(string $slug, string $username): ?Project;

    /**
     * Obtener proyectos populares (más vistos)
     */
    public function getPopularProjects(int $limit = 6): Collection;

    /**
     * Obtener proyectos recientes
     */
    public function getRecentProjects(int $limit = 6): Collection;

    /**
     * Crear nuevo proyecto
     */
    public function createProject(array $projectDetails): Project;

    /**
     * Actualizar proyecto existente
     */
    public function updateProject(int $projectId, array $newDetails): bool;

    /**
     * Eliminar proyecto
     */
    public function deleteProject(int $projectId): bool;

    /**
     * Incrementar contador de vistas del proyecto
     */
    public function incrementProjectViews(int $projectId): bool;

    /**
     * Obtener estadísticas de proyectos del usuario
     */
    public function getUserProjectStats(int $userId): array;

    /**
     * Obtener proyectos relacionados por categoría
     */
    public function getRelatedProjects(Project $project, int $limit = 4): Collection;
}