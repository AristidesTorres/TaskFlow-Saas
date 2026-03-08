<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\TaskComment;
use App\Models\User;
use App\Models\Workspace;

class TaskCommentPolicy
{
    public function create(User $user, Task $task): bool
    {
        return $this->belongsToWorkspace($user, $task->workspace);
    }

    public function delete(User $user, TaskComment $comment): bool
    {
        $task = $comment->task;

        if (! $task) {
            return false;
        }

        if ($comment->user_id === $user->id) {
            return true;
        }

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
