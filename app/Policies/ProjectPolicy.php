<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use App\Models\Workspace;

class ProjectPolicy
{
    public function manage(User $user, Project $project): bool
    {
        $workspace = $project->workspace;

        if (! $workspace) {
            return false;
        }

        return $user->isWorkspaceOwner($workspace) || $user->hasWorkspaceRole($workspace, Workspace::ROLE_ADMIN);
    }
}
