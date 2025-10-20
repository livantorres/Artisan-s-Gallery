<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Verificar si el usuario puede actualizar el proyecto
     */
    public function update(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }

    /**
     * Verificar si el usuario puede eliminar el proyecto
     */
    public function delete(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }

    /**
     * Verificar si el usuario puede ver el proyecto (para edición)
     */
    public function view(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }
}