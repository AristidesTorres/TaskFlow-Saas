<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskCommentController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\WorkspaceController;
use App\Http\Controllers\WorkspaceMemberController;
use App\Http\Controllers\WorkspaceProjectController;
use App\Http\Controllers\WorkspaceTaskController;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    $workspace = $user->workspaces()->orderBy('name')->first();

    if ($workspace) {
        return redirect()->route('workspaces.dashboard', $workspace);
    }

    return redirect()->route('workspaces.create');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/workspaces/create', [WorkspaceController::class, 'create'])->name('workspaces.create');
    Route::post('/workspaces', [WorkspaceController::class, 'store'])->name('workspaces.store');
});

Route::middleware(['auth', 'workspace.member'])
    ->prefix('w/{workspace:slug}')
    ->group(function () {
        Route::get('/', function (Workspace $workspace) {
            $workspace->loadCount(['projects', 'tasks', 'members']);
            $workspace->load(['members' => function ($query) {
                $query->orderBy('name');
            }, 'projects' => function ($query) {
                $query->latest();
            }]);

            $recentTasks = $workspace->tasks()
                ->with(['status', 'assignee'])
                ->latest()
                ->limit(5)
                ->get();

            $statusSummary = $workspace->taskStatuses()
                ->withCount('tasks')
                ->orderBy('position')
                ->get();

            $chartData = [
                'labels' => $statusSummary->pluck('name'),
                'values' => $statusSummary->pluck('tasks_count'),
            ];

            $activity = $workspace->tasks()
                ->with(['assignee', 'status'])
                ->orderByDesc('updated_at')
                ->limit(5)
                ->get();

            $stats = [
                'projects' => $workspace->projects_count,
                'tasks' => $workspace->tasks_count,
                'members' => $workspace->members_count,
            ];

            return view('workspaces.dashboard', [
                'workspace' => $workspace,
                'stats' => $stats,
                'recentTasks' => $recentTasks,
                'chartData' => $chartData,
                'activity' => $activity,
            ]);
        })->name('workspaces.dashboard');

        Route::get('/board', [WorkspaceTaskController::class, 'index'])
            ->name('workspaces.board');

        Route::post('/tasks', [WorkspaceTaskController::class, 'store'])
            ->name('workspaces.tasks.store');

        Route::patch('/tasks/{task}', [WorkspaceTaskController::class, 'update'])
            ->name('workspaces.tasks.update');

        Route::post('/tasks/reorder', [WorkspaceTaskController::class, 'reorder'])
            ->name('workspaces.tasks.reorder');

        Route::get('/tasks/{task}', [TaskController::class, 'show'])
            ->name('workspaces.tasks.show');

        Route::patch('/tasks/{task}/details', [TaskController::class, 'update'])
            ->name('workspaces.tasks.details.update');

        Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
            ->name('workspaces.tasks.destroy');

        Route::post('/tasks/{task}/comments', [TaskCommentController::class, 'store'])
            ->name('workspaces.tasks.comments.store');

        Route::delete('/tasks/{task}/comments/{comment}', [TaskCommentController::class, 'destroy'])
            ->name('workspaces.tasks.comments.destroy');

        Route::post('/projects', [WorkspaceProjectController::class, 'store'])
            ->name('workspaces.projects.store');

        Route::patch('/projects/{project}', [WorkspaceProjectController::class, 'update'])
            ->name('workspaces.projects.update');

        Route::delete('/projects/{project}', [WorkspaceProjectController::class, 'destroy'])
            ->name('workspaces.projects.destroy');

        Route::post('/members', [WorkspaceMemberController::class, 'store'])
            ->name('workspaces.members.store');

        Route::patch('/members/{member}', [WorkspaceMemberController::class, 'update'])
            ->name('workspaces.members.update');

        Route::delete('/members/{member}', [WorkspaceMemberController::class, 'destroy'])
            ->name('workspaces.members.destroy');
    });

require __DIR__.'/auth.php';
