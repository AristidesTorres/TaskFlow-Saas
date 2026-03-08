<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.4em] text-indigo-400">Tarea</p>
                <h2 class="text-3xl font-semibold text-slate-900">{{ $task->title }}</h2>
                <p class="text-sm text-slate-500">Workspace / {{ $workspace->name }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('workspaces.board', $workspace) }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-white">
                    Volver al tablero
                </a>
                <form method="POST" action="{{ route('workspaces.tasks.destroy', [$workspace, $task]) }}" onsubmit="return confirm('¿Eliminar definitivamente esta tarea?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-2 rounded-2xl border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-600">
                        Eliminar
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @if (session('status'))
                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 px-6 py-4 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 rounded-3xl bg-white p-8 shadow-sm">
                    <h3 class="text-xl font-semibold text-slate-900">Detalles de la tarea</h3>
                    <p class="mt-2 text-sm text-slate-500">Actualiza la información clave para tu equipo.</p>

                    <form method="POST" action="{{ route('workspaces.tasks.details.update', [$workspace, $task]) }}" class="mt-6 space-y-4">
                        @csrf
                        @method('PATCH')

                        <div class="space-y-1">
                            <label class="text-sm text-slate-600">Título</label>
                            <input type="text" name="title" value="{{ old('title', $task->title) }}" required class="w-full rounded-2xl border border-slate-200 px-4 py-2" />
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <div class="space-y-1">
                                <label class="text-sm text-slate-600">Proyecto</label>
                                <select name="project_id" class="w-full rounded-2xl border border-slate-200 px-4 py-2">
                                    <option value="">Sin proyecto</option>
                                    @foreach($workspace->projects as $project)
                                        <option value="{{ $project->id }}" @selected(old('project_id', $task->project_id) == $project->id)>{{ $project->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm text-slate-600">Estado</label>
                                <select name="task_status_id" class="w-full rounded-2xl border border-slate-200 px-4 py-2">
                                    @foreach($statuses as $status)
                                        <option value="{{ $status->id }}" @selected(old('task_status_id', $task->task_status_id) == $status->id)>{{ $status->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm text-slate-600">Responsable</label>
                                <select name="assignee_id" class="w-full rounded-2xl border border-slate-200 px-4 py-2">
                                    <option value="">Sin asignar</option>
                                    @foreach($workspace->members as $member)
                                        <option value="{{ $member->id }}" @selected(old('assignee_id', $task->assignee_id) == $member->id)>{{ $member->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm text-slate-600">Prioridad</label>
                                <select name="priority" class="w-full rounded-2xl border border-slate-200 px-4 py-2">
                                    <option value="">Sin definir</option>
                                    @foreach(['low' => 'Baja', 'medium' => 'Media', 'high' => 'Alta'] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('priority', $task->priority) == $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm text-slate-600">Fecha límite</label>
                                <input type="date" name="due_date" value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-2" />
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm text-slate-600">Descripción</label>
                            <textarea name="description" rows="5" class="w-full rounded-2xl border border-slate-200 px-4 py-2">{{ old('description', $task->description) }}</textarea>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('workspaces.board', $workspace) }}" class="rounded-2xl border border-slate-200 px-4 py-2 text-sm text-slate-600">Cancelar</a>
                            <button type="submit" class="rounded-2xl bg-slate-900 px-5 py-2 text-sm font-semibold text-white">Guardar cambios</button>
                        </div>
                    </form>
                </div>

                <div class="rounded-3xl bg-white p-8 shadow-sm">
                    <h3 class="text-xl font-semibold text-slate-900">Metadatos</h3>
                    <dl class="mt-4 space-y-3 text-sm text-slate-500">
                        <div class="flex justify-between">
                            <dt>Creada</dt>
                            <dd>{{ $task->created_at->diffForHumans() }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Actualizada</dt>
                            <dd>{{ $task->updated_at->diffForHumans() }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>ID</dt>
                            <dd>#{{ $task->id }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="rounded-3xl bg-white p-8 shadow-sm">
                <h3 class="text-xl font-semibold text-slate-900">Comentarios</h3>
                <p class="mt-2 text-sm text-slate-500">Comparte notas o decisiones relevantes del equipo.</p>

                <form method="POST" action="{{ route('workspaces.tasks.comments.store', [$workspace, $task]) }}" class="mt-6 space-y-3">
                    @csrf
                    <textarea name="body" rows="3" class="w-full rounded-2xl border border-slate-200 px-4 py-2" placeholder="Escribe una actualización..." required></textarea>
                    <div class="flex justify-end">
                        <button type="submit" class="rounded-2xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Publicar comentario</button>
                    </div>
                </form>

                <div class="mt-6 space-y-4">
                    @forelse($task->comments as $comment)
                        <div class="rounded-2xl border border-slate-100 px-5 py-4">
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <div class="font-semibold text-slate-700">{{ $comment->author->name }}</div>
                                <div>{{ $comment->created_at->diffForHumans() }}</div>
                            </div>
                            <p class="mt-3 text-sm text-slate-600">{{ $comment->body }}</p>
                            <div class="mt-3 flex justify-end">
                                <form method="POST" action="{{ route('workspaces.tasks.comments.destroy', [$workspace, $task, $comment]) }}" onsubmit="return confirm('¿Eliminar este comentario?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-500">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">Aún no hay comentarios en esta tarea.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
