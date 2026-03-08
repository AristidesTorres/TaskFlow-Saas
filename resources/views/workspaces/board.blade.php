<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.4em] text-indigo-400">Tablero</p>
                <h2 class="text-3xl font-semibold text-slate-900 dark:text-white">{{ $workspace->name }}</h2>
                <p class="text-sm text-slate-500">Visualiza tareas por estado y proyecto.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('workspaces.dashboard', $workspace) }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-white">
                    Volver al overview
                </a>
                <button form="quick-task" class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-indigo-500 to-violet-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30">
                    + Nueva tarea
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto w-full px-4 sm:px-6 lg:px-12 space-y-6">
            @if (session('status'))
                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 px-6 py-4 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            <div class="rounded-3xl bg-white p-6 shadow-sm">
                <form id="quick-task" method="POST" action="{{ route('workspaces.tasks.store', $workspace) }}" class="grid gap-4 lg:grid-cols-5">
                    @csrf
                    <div>
                        <label class="text-sm text-slate-600">Título</label>
                        <input type="text" name="title" required class="w-full rounded-2xl border border-slate-200 px-4 py-2" placeholder="Ej. Diseñar wireframe" />
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Proyecto</label>
                        <select name="project_id" class="w-full rounded-2xl border border-slate-200 px-4 py-2">
                            <option value="">Sin proyecto</option>
                            @foreach($workspace->projects as $project)
                                <option value="{{ $project->id }}">{{ $project->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Estado</label>
                        <select name="task_status_id" class="w-full rounded-2xl border border-slate-200 px-4 py-2">
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-sm text-slate-600">Responsable</label>
                        <select name="assignee_id" class="w-full rounded-2xl border border-slate-200 px-4 py-2">
                            <option value="">Sin asignar</option>
                            @foreach($workspace->members as $member)
                                <option value="{{ $member->id }}">{{ $member->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col justify-end">
                        <button type="submit" class="w-full rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Crear</button>
                    </div>
                    <div class="lg:col-span-4">
                        <label class="text-sm text-slate-600">Descripción</label>
                        <textarea name="description" rows="2" class="w-full rounded-2xl border border-slate-200 px-4 py-2" placeholder="Detalles opcionales"></textarea>
                    </div>
                </form>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4" data-kanban-board data-reorder-url="{{ route('workspaces.tasks.reorder', $workspace) }}" data-csrf="{{ csrf_token() }}">
                @foreach($statuses as $status)
                    <div class="rounded-3xl bg-white/80 p-4 shadow-sm backdrop-blur" data-column="{{ $status->id }}">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $status->name }}</p>
                                <p class="text-xs text-slate-500">{{ $status->tasks->count() }} tareas</p>
                            </div>
                        </div>

                        <div class="mt-4 space-y-3 min-h-[140px]" data-column-body>
                            @forelse($status->tasks as $task)
                                <div class="rounded-2xl border border-slate-100 p-4" draggable="true" data-task-card data-task-id="{{ $task->id }}" data-status-id="{{ $status->id }}">
                                    <div class="flex items-center justify-between gap-2">
                                        <a href="{{ route('workspaces.tasks.show', [$workspace, $task]) }}" class="font-semibold text-slate-900 hover:text-indigo-600">
                                            {{ $task->title }}
                                        </a>
                                        @if($task->project)
                                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs text-slate-600">{{ $task->project->name }}</span>
                                        @endif
                                    </div>
                                    @if($task->description)
                                        <p class="mt-2 text-sm text-slate-500">{{ \Illuminate\Support\Str::limit($task->description, 120) }}</p>
                                    @endif
                                    <div class="mt-3 flex flex-col gap-2 text-xs text-slate-500">
                                        <div class="flex items-center justify-between">
                                            <span class="font-semibold text-slate-600">{{ $task->assignee?->name ?? 'Sin asignar' }}</span>
                                            <span class="text-[10px] uppercase tracking-wide text-slate-400">ID #{{ $task->id }}</span>
                                        </div>
                                        <form method="POST" action="{{ route('workspaces.tasks.update', [$workspace, $task]) }}" class="flex flex-wrap items-center gap-2" data-task-update-form>
                                            @csrf
                                            @method('PATCH')
                                            <select name="task_status_id" class="rounded-full border border-slate-200 px-2 py-1 text-xs">
                                                @foreach($statuses as $option)
                                                    <option value="{{ $option->id }}" @selected($task->task_status_id === $option->id)>{{ $option->name }}</option>
                                                @endforeach
                                            </select>
                                            <select name="project_id" class="rounded-full border border-slate-200 px-2 py-1 text-xs">
                                                <option value="">Sin proyecto</option>
                                                @foreach($workspace->projects as $project)
                                                    <option value="{{ $project->id }}" @selected($task->project_id === $project->id)>{{ $project->name }}</option>
                                                @endforeach
                                            </select>
                                            <select name="assignee_id" class="rounded-full border border-slate-200 px-2 py-1 text-xs">
                                                <option value="">Sin asignar</option>
                                                @foreach($workspace->members as $member)
                                                    <option value="{{ $member->id }}" @selected($task->assignee_id === $member->id)>{{ $member->name }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold text-white">Actualizar</button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="rounded-2xl border border-dashed border-slate-200 p-6 text-center text-xs text-slate-400">
                                    No hay tareas en este estado.
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
