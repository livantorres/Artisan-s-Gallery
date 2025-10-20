<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Project;
use App\Repositories\ProjectRepository;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicProfileController extends Controller
{
    public function __construct(
        private ProjectRepository $projectRepository
    ) {}

    /**
     * Mostrar perfil público de usuario
     */
    public function show(string $username): View
    {
        $user = User::where('username', $username)
            ->withPublishedProjects()
            ->firstOrFail();

        $projects = $this->projectRepository->getUserProjects($user->id, 12);

        // Incrementar estadísticas de perfil (podría implementarse)
        // $this->incrementProfileViews($user);

        return view('public.profile', compact('user', 'projects'));
    }

    /**
     * Mostrar proyecto específico en perfil público
     */
    public function showProject(string $username, Project $project): View
    {
        // Verificar que el proyecto pertenezca al usuario y esté publicado
        if ($project->user->username !== $username || !$project->is_published) {
            abort(404);
        }

        // Incrementar contador de vistas
        $this->projectRepository->incrementProjectViews($project->id);

        // Obtener proyectos relacionados
        $relatedProjects = $this->projectRepository->getRelatedProjects($project, 4);

        return view('public.project-show', compact('project', 'relatedProjects'));
    }

    /**
     * Incrementar contador de vistas del perfil (para futura implementación)
     */
    private function incrementProfileViews(User $user): void
    {
        // Podría implementarse un contador de vistas de perfil
        // $user->increment('profile_views');
    }
}