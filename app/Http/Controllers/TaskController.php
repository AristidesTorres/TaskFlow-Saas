<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function show(Workspace $workspace, Task $task)
    {
        $this->ensureTaskBelongsToWorkspace($workspace, $task);
        $this->authorize('view', $task);

        $task->load([
            'project',
            'status',
            'assignee',
            'comments' => function ($query) {
                $query->with('author')
                    ->latest();
            },
        ]);
        $workspace->load(['projects' => fn ($query) => $query->orderBy('name'), 'members' => fn ($query) => $query->orderBy('name')]);

        $statuses = TaskStatus::where('workspace_id', $workspace->id)
            ->orderBy('position')
            ->get();

        return view('tasks.show', [
            'workspace' => $workspace,
            'task' => $task,
            'statuses' => $statuses,
        ]);
    }

    public function update(Request $request, Workspace $workspace, Task $task)
    {
        $this->ensureTaskBelongsToWorkspace($workspace, $task);
        $this->authorize('update', $task);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'task_status_id' => ['required', 'integer'],
            'project_id' => ['nullable', 'integer'],
            'assignee_id' => ['nullable', 'integer'],
            'priority' => ['nullable', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
        ]);

        $this->ensureStatusBelongsToWorkspace($workspace, $data['task_status_id']);
        $this->ensureProjectBelongsToWorkspace($workspace, $data['project_id'] ?? null);
        $this->ensureMemberBelongsToWorkspace($workspace, $data['assignee_id'] ?? null);

        $task->update($data);

        return redirect()->route('workspaces.tasks.show', [$workspace, $task])
            ->with('status', 'Tarea actualizada correctamente.');
    }

    public function destroy(Workspace $workspace, Task $task)
    {
        $this->ensureTaskBelongsToWorkspace($workspace, $task);
        $this->authorize('delete', $task);

        $task->delete();

        return redirect()->route('workspaces.dashboard', $workspace)
            ->with('status', 'Tarea eliminada.');
    }

    protected function ensureTaskBelongsToWorkspace(Workspace $workspace, Task $task): void
    {
        abort_unless($task->workspace_id === $workspace->id, 404);
    }

    protected function ensureStatusBelongsToWorkspace(Workspace $workspace, int $statusId): void
    {
        abort_unless($workspace->taskStatuses()->whereKey($statusId)->exists(), 422);
    }

    protected function ensureProjectBelongsToWorkspace(Workspace $workspace, ?int $projectId): void
    {
        if (! $projectId) {
            return;
        }

        abort_unless(
            $workspace->projects()->whereKey($projectId)->exists(),
            422
        );
    }

    protected function ensureMemberBelongsToWorkspace(Workspace $workspace, ?int $memberId): void
    {
        if (! $memberId) {
            return;
        }

        abort_unless(
            $workspace->members()->whereKey($memberId)->exists(),
            422
        );
    }
}
