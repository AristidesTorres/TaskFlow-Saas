<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;

class TaskPolicy
{
    public function view(User $user, Task $task): bool
    {
        return $this->belongsToWorkspace($user, $task->workspace);
    }

    public function update(User $user, Task $task): bool
    {
        $workspace = $task->workspace;

        if (! $workspace) {
            return false;
        }

        if ($user->isWorkspaceOwner($workspace) || $user->hasWorkspaceRole($workspace, Workspace::ROLE_ADMIN)) {
            return true;
        }

        return $task->assignee_id === $user->id;
    }

    public function delete(User $user, Task $task): bool
    {
        $workspace = $task->workspace;

        if (! $workspace) {
            return false;
        }

        return $user->isWorkspaceOwner($workspace) || $user->hasWorkspaceRole($workspace, Workspace::ROLE_ADMIN);
    }

    protected function belongsToWorkspace(User $user, ?Workspace $workspace): bool
    {
        if (! $workspace) {
            return false;
        }

        return $workspace->members()->whereKey($user->id)->exists();
    }
}
