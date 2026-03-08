<?php

namespace App\Providers;

use App\Models\Project;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\Workspace;
use App\Policies\ProjectPolicy;
use App\Policies\TaskCommentPolicy;
use App\Policies\TaskPolicy;
use App\Observers\WorkspaceObserver;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Workspace::observe(WorkspaceObserver::class);

        Gate::policy(Task::class, TaskPolicy::class);
        Gate::policy(TaskComment::class, TaskCommentPolicy::class);
        Gate::policy(Project::class, ProjectPolicy::class);

        View::composer('layouts.navigation', function ($view) {
            $user = Auth::user();

            if (! $user) {
                return;
            }

            $workspaces = $user->workspaces()
                ->orderBy('name')
                ->get();

            $view->with('navigationWorkspaces', $workspaces);
        });

        Gate::define('workspace.manage', function ($user, Workspace $workspace): bool {
            return $user->isWorkspaceOwner($workspace)
                || $user->hasWorkspaceRole($workspace, Workspace::ROLE_ADMIN);
        });

        Gate::define('project.create', function ($user, Workspace $workspace): bool {
            return Gate::forUser($user)->allows('workspace.manage', $workspace);
        });

        Gate::define('task.manage', function ($user, Task $task): bool {
            $workspace = $task->workspace;

            if (! $workspace) {
                return false;
            }

            if ($user->isWorkspaceOwner($workspace) || $user->hasWorkspaceRole($workspace, Workspace::ROLE_ADMIN)) {
                return true;
            }

            return $task->assignee_id === $user->id;
        });
    }
}
