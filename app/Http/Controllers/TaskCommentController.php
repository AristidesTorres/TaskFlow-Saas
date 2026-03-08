<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskComment;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskCommentController extends Controller
{
    public function store(Request $request, Workspace $workspace, Task $task)
    {
        $this->ensureTaskBelongsToWorkspace($workspace, $task);
        $this->authorize('create', [TaskComment::class, $task]);

        $data = $request->validate([
            'body' => ['required', 'string'],
        ]);

        $task->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        return redirect()->route('workspaces.tasks.show', [$workspace, $task])
            ->with('status', 'Comentario agregado.');
    }

    public function destroy(Request $request, Workspace $workspace, Task $task, TaskComment $comment)
    {
        $this->ensureTaskBelongsToWorkspace($workspace, $task);
        abort_unless($comment->task_id === $task->id, 404);
        $this->authorize('delete', $comment);

        $comment->delete();

        return redirect()->route('workspaces.tasks.show', [$workspace, $task])
            ->with('status', 'Comentario eliminado.');
    }

    protected function ensureTaskBelongsToWorkspace(Workspace $workspace, Task $task): void
    {
        abort_unless($task->workspace_id === $workspace->id, 404);
    }
}
