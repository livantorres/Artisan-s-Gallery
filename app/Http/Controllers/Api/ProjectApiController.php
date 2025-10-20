<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\ProjectCollection;
use App\Models\Project;
use App\Models\User;
use App\Repositories\ProjectRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectApiController extends Controller
{
    public function __construct(
        private ProjectRepository $projectRepository
    ) {}

    /**
     * Listar todos los proyectos publicados (API pública)
     */
    public function index(Request $request): JsonResource
    {
        $perPage = $request->get('per_page', 12);
        $search = $request->get('search');
        $category = $request->get('category');

        $projects = $this->projectRepository->getAllProjects($perPage);

        if ($search) {
            $projects = $this->projectRepository->searchProjects($search, $perPage);
        }

        if ($category && $category !== 'all') {
            $projects = $this->projectRepository->getProjectsByCategory($category, $perPage);
        }

        return new ProjectCollection($projects);
    }

    /**
     * Mostrar proyecto específico (API pública)
     */
    public function show(Project $project): JsonResource|JsonResponse
    {
        // Solo proyectos publicados
        if (!$project->is_published) {
            return response()->json(['error' => 'Project not found'], 404);
        }

        // Incrementar vistas via API
        $this->projectRepository->incrementProjectViews($project->id);

        return new ProjectResource($project->load('user'));
    }

    /**
     * Listar proyectos de un usuario específico (API pública)
     */
    public function userProjects(string $username): JsonResource
    {
        $user = User::where('username', $username)->firstOrFail();
        $projects = $this->projectRepository->getUserProjects($user->id, 12);

        return new ProjectCollection($projects);
    }

    /**
     * Listar proyectos del usuario autenticado (API protegida)
     */
    public function myProjects(Request $request): JsonResource
    {
        $perPage = $request->get('per_page', 12);
        $projects = $this->projectRepository->getUserProjects(
            $request->user()->id, 
            $perPage
        );

        return new ProjectCollection($projects);
    }

    /**
     * Crear nuevo proyecto (API protegida)
     */
    public function store(Request $request): JsonResource
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:100',
            'category' => 'required|string|max:100',
            'project_url' => 'nullable|url|max:255',
            'is_published' => 'boolean',
        ]);

        $project = $this->projectRepository->createProject([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        return new ProjectResource($project->load('user'));
    }

    /**
     * Actualizar proyecto (API protegida)
     */
    public function update(Request $request, Project $project): JsonResource|JsonResponse
    {
        // Verificar autorización
        if ($project->user_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|min:100',
            'category' => 'sometimes|string|max:100',
            'project_url' => 'nullable|url|max:255',
            'is_published' => 'boolean',
        ]);

        $this->projectRepository->updateProject($project->id, $validated);
        $project->refresh();

        return new ProjectResource($project->load('user'));
    }

    /**
     * Eliminar proyecto (API protegida)
     */
    public function destroy(Request $request, Project $project): JsonResponse
    {
        // Verificar autorización
        if ($project->user_id !== $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $this->projectRepository->deleteProject($project->id);

        return response()->json([
            'success' => true,
            'message' => 'Project deleted successfully',
        ]);
    }

    /**
     * Obtener estadísticas de proyectos del usuario (API protegida)
     */
    public function stats(Request $request): JsonResponse
    {
        $stats = $this->projectRepository->getUserProjectStats($request->user()->id);

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }
}