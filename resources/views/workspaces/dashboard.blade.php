<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.4em] text-indigo-400">Workspace</p>
                <h2 class="text-3xl font-semibold text-slate-900 dark:text-white">{{ $workspace->name }}</h2>
                <p class="text-sm text-slate-500">{{ $workspace->slug }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('workspaces.board', $workspace) }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-white">
                    Ver tablero
                </a>
                <button class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-white">
                    Invitar miembros
                </button>
                <button class="inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-indigo-500 to-violet-500 px-4 py-2 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30">
                    Crear proyecto
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto w-full px-4 sm:px-6 lg:px-12 space-y-8">
            @if (session('status'))
                <div class="rounded-3xl border border-emerald-200 bg-emerald-50 px-6 py-4 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-3xl border border-rose-200 bg-rose-50 px-6 py-4 text-sm text-rose-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="grid gap-6 sm:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Proyectos</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['projects'] }}</p>
                    <p class="text-xs text-slate-400">Activos dentro del workspace</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Tareas</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['tasks'] }}</p>
                    <p class="text-xs text-slate-400">Últimas 24 horas y backlog</p>
                </div>
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <p class="text-sm text-slate-500">Miembros</p>
                    <p class="mt-2 text-3xl font-bold text-slate-900">{{ $stats['members'] }}</p>
                    <p class="text-xs text-slate-400">Roles owner/admin/member</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-indigo-400">Overview</p>
                            <h3 class="text-xl font-semibold text-slate-900">Salud del workspace</h3>
                            <p class="text-sm text-slate-500">Resumen con los principales indicadores.</p>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-3">
                        <div class="rounded-2xl border border-slate-100 p-4">
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Proyectos</p>
                            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['projects'] }}</p>
                            <p class="text-xs text-slate-400">Activos</p>
                        </div>
                        <div class="rounded-2xl border border-slate-100 p-4">
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Tareas</p>
                            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['tasks'] }}</p>
                            <p class="text-xs text-slate-400">Totales</p>
                        </div>
                        <div class="rounded-2xl border border-slate-100 p-4">
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Miembros</p>
                            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $stats['members'] }}</p>
                            <p class="text-xs text-slate-400">Usuarios</p>
                        </div>
                    </div>

                    <div class="mt-8">
                        <canvas class="max-h-64" data-chart-tasks-by-status data-chart='@json($chartData)'></canvas>
                    </div>
                </div>

                <div class="rounded-3xl bg-gradient-to-br from-slate-900 to-indigo-900 p-6 text-white">
                    <p class="text-xs uppercase tracking-[0.3em] text-indigo-200">Productividad</p>
                    <h3 class="mt-2 text-xl font-semibold">Sincroniza a tu equipo</h3>
                    <p class="mt-2 text-sm text-indigo-100/80">Define objetivos por trimestre y recibe insights automáticos.</p>
                    <ul class="mt-6 space-y-3 text-sm text-indigo-100/80">
                        <li class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-emerald-400"></span>
                            Reescribe procesos
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-sky-400"></span>
                            Conecta tableros
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-rose-400"></span>
                            Visualiza KPIs clave
                        </li>
                    </ul>
                    <div class="mt-8">
                        <button class="w-full rounded-2xl bg-white/10 px-4 py-3 text-sm font-medium text-white hover:bg-white/20">
                            Configurar estados y roles
                        </button>
                    </div>
                </div>

                <div class="rounded-3xl border border-dashed border-slate-200 p-6 text-slate-600">
                    <h3 class="text-lg font-semibold text-slate-900">Onboarding pendiente</h3>
                    <p class="mt-2 text-sm">Completa estos pasos para que el workspace quede listo.</p>

                    <div class="mt-6 space-y-6 text-left">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-indigo-400">Invitar miembros</p>
                            <form method="POST" action="{{ route('workspaces.members.store', $workspace) }}" class="mt-3 space-y-2">
                                @csrf
                                <input type="hidden" name="role" value="member">
                                <div class="space-y-1">
                                    <label class="text-xs text-slate-500">Correo</label>
                                    <input type="email" name="email" required class="w-full rounded-2xl border border-slate-200 px-4 py-2" placeholder="alguien@empresa.com" />
                                </div>
                                <div class="space-y-1">
                                    <label class="text-xs text-slate-500">Nombre (opcional)</label>
                                    <input type="text" name="name" class="w-full rounded-2xl border border-slate-200 px-4 py-2" placeholder="Nombre del miembro" />
                                </div>
                                <button type="submit" class="w-full rounded-2xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white">Enviar invitación</button>
                            </form>
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.3em] text-indigo-400">Crear proyecto</p>
                            <form method="POST" action="{{ route('workspaces.projects.store', $workspace) }}" class="mt-3 space-y-2">
                                @csrf
                                <div class="space-y-1">
                                    <label class="text-xs text-slate-500">Nombre</label>
                                    <input type="text" name="name" required class="w-full rounded-2xl border border-slate-200 px-4 py-2" placeholder="Ej. Lanzamiento Q2" />
                                </div>
                                <div class="space-y-1">
                                    <label class="text-xs text-slate-500">Descripción</label>
                                    <textarea name="description" rows="2" class="w-full rounded-2xl border border-slate-200 px-4 py-2" placeholder="Objetivo del proyecto"></textarea>
                                </div>
                                <button type="submit" class="w-full rounded-2xl border border-slate-200 px-4 py-2 text-xs font-semibold text-slate-700">Crear proyecto</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid gap-6 sm:grid-cols-3">
                <div class="rounded-3xl bg-white p-6 shadow-sm lg:col-span-2">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-indigo-400">Actividad reciente</p>
                            <h3 class="text-xl font-semibold text-slate-900">Tareas recién actualizadas</h3>
                        </div>
                        <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Ver todas</a>
                    </div>

                    <div class="mt-6 space-y-3">
                        @forelse($recentTasks as $task)
                            <div class="rounded-2xl border border-slate-100 px-4 py-3 flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-slate-900">{{ $task->title }}</p>
                                    <p class="text-sm text-slate-500">{{ $task->status?->name }} • {{ optional($task->assignee)->name ?? 'Sin asignar' }}</p>
                                </div>
                                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                    #{{ $task->id }}
                                </span>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-slate-200 p-8 text-center text-slate-400">
                                No hay actividad reciente. Crea tareas para comenzar.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="rounded-3xl bg-gradient-to-br from-slate-900 to-indigo-900 p-6 text-white">
                    <p class="text-xs uppercase tracking-[0.4em] text-indigo-200">Resumen</p>
                    <h3 class="mt-2 text-2xl font-semibold">Estado del workspace</h3>
                    <p class="mt-3 text-sm text-indigo-100/80">
                        Mantén a tu equipo alineado con roles, proyectos y flujos Kanban personalizados por workspace.
                    </p>
                    <ul class="mt-6 space-y-3 text-sm text-indigo-100/90">
                        <li class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-emerald-300"></span>
                            {{ $stats['members'] }} miembros activos colaborando
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-amber-300"></span>
                            {{ $stats['projects'] }} proyectos conectados al roadmap
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-sky-300"></span>
                            {{ $stats['tasks'] }} tareas trackeadas en tableros Kanban
                        </li>
                    </ul>
                    <div class="mt-8">
                        <button class="w-full rounded-2xl bg-white/10 px-4 py-3 text-sm font-medium text-white hover:bg-white/20">
                            Configurar estados y roles
                        </button>
                    </div>
                </div>
            </div>

            @can('project.create', $workspace)
                <div class="grid gap-6 lg:grid-cols-3">
                    <div class="lg:col-span-2 rounded-3xl bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs uppercase tracking-[0.3em] text-indigo-400">Proyectos</p>
                                <h3 class="text-xl font-semibold text-slate-900">Roadmap activo</h3>
                                <p class="text-sm text-slate-500">Organiza los tableros por iniciativa o cliente.</p>
                            </div>
                        </div>

                        <div class="mt-6 space-y-4">
                            @forelse($workspace->projects as $project)
                                <div class="rounded-2xl border border-slate-100 px-4 py-4">
                                    <form method="POST" action="{{ route('workspaces.projects.update', [$workspace, $project]) }}" class="space-y-3">
                                        @csrf
                                        @method('PATCH')
                                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                                            <div class="flex-1 space-y-2">
                                                <input type="text" name="name" value="{{ old('name', $project->name) }}" class="w-full rounded-2xl border border-slate-200 px-4 py-2 font-semibold text-slate-900" />
                                                <textarea name="description" rows="2" class="w-full rounded-2xl border border-slate-200 px-4 py-2 text-sm text-slate-600" placeholder="Descripción opcional">{{ old('description', $project->description) }}</textarea>
                                            </div>
                                            <div class="flex flex-col gap-2 md:w-40">
                                                <button type="submit" class="rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Guardar</button>
                                                <button type="submit" form="delete-project-{{ $project->id }}" class="w-full rounded-2xl border border-rose-200 px-4 py-2 text-sm font-semibold text-rose-600" onclick="return confirm('¿Eliminar el proyecto {{ $project->name }}?')">
                                                    Eliminar
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                    <form id="delete-project-{{ $project->id }}" method="POST" action="{{ route('workspaces.projects.destroy', [$workspace, $project]) }}" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            @empty
                                <div class="rounded-2xl border border-dashed border-slate-200 p-8 text-center text-slate-400">
                                    Aún no tienes proyectos. Agrega uno para empezar a agrupar tareas.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="rounded-3xl bg-white p-6 shadow-sm">
                        <p class="text-xs uppercase tracking-[0.3em] text-indigo-400">Nuevo proyecto</p>
                        <h3 class="mt-2 text-xl font-semibold text-slate-900">Crear iniciativa</h3>
                        <p class="mt-2 text-sm text-slate-500">Cada proyecto genera su tablero Kanban y métricas.</p>

                        <form method="POST" action="{{ route('workspaces.projects.store', $workspace) }}" class="mt-6 space-y-4">
                            @csrf
                            <div class="space-y-1">
                                <label class="text-sm text-slate-600">Nombre</label>
                                <input type="text" name="name" required class="w-full rounded-2xl border border-slate-200 px-4 py-2" placeholder="Ej. Onboarding clientes" />
                            </div>
                            <div class="space-y-1">
                                <label class="text-sm text-slate-600">Descripción</label>
                                <textarea name="description" rows="3" class="w-full rounded-2xl border border-slate-200 px-4 py-2" placeholder="Resumen del objetivo"></textarea>
                            </div>
                            <button type="submit" class="w-full rounded-2xl bg-gradient-to-r from-indigo-500 to-violet-500 px-4 py-3 text-sm font-semibold text-white">Crear proyecto</button>
                        </form>
                    </div>
                </div>
            @endcan

            <div class="grid gap-6 lg:grid-cols-3">
                <div class="lg:col-span-2 rounded-3xl bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-indigo-400">Miembros</p>
                            <h3 class="text-xl font-semibold text-slate-900">Equipo del workspace</h3>
                        </div>
                    </div>

                    <div class="mt-6 space-y-4">
                        @foreach($workspace->members as $member)
                            <div class="rounded-2xl border border-slate-100 px-4 py-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                                <div>
                                    <p class="font-medium text-slate-900">{{ $member->name }}</p>
                                    <p class="text-sm text-slate-500">{{ $member->email }}</p>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <form method="POST" action="{{ route('workspaces.members.update', [$workspace, $member]) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="rounded-2xl border border-slate-200 px-3 py-2 text-sm">
                                            @foreach(['owner' => 'Owner', 'admin' => 'Admin', 'member' => 'Member'] as $value => $label)
                                                <option value="{{ $value }}" @selected($member->pivot->role === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="rounded-2xl bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Actualizar</button>
                                    </form>

                                    @if ($workspace->owner_id !== $member->id)
                                        <form method="POST" action="{{ route('workspaces.members.destroy', [$workspace, $member]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-2xl border border-rose-200 px-4 py-2 text-xs font-semibold text-rose-600" onclick="return confirm('¿Eliminar a {{ $member->name }} del workspace?')">
                                                Eliminar
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-3xl bg-white p-6 shadow-sm">
                    <p class="text-xs uppercase tracking-[0.3em] text-indigo-400">Invitar</p>
                    <h3 class="mt-2 text-xl font-semibold text-slate-900">Agregar miembro</h3>
                    <p class="mt-2 text-sm text-slate-500">Comparte acceso con tu equipo asignando rol desde el inicio.</p>

                    <form method="POST" action="{{ route('workspaces.members.store', $workspace) }}" class="mt-6 space-y-4">
                        @csrf
                        <div class="space-y-1">
                            <label class="text-sm text-slate-600">Nombre</label>
                            <input type="text" name="name" class="w-full rounded-2xl border border-slate-200 px-4 py-2" placeholder="Ej. Ana Prieto">
                        </div>
                        <div class="space-y-1">
                            <label class="text-sm text-slate-600">Email</label>
                            <input type="email" name="email" required class="w-full rounded-2xl border border-slate-200 px-4 py-2" placeholder="ana@empresa.com">
                        </div>
                        <div class="space-y-1">
                            <label class="text-sm text-slate-600">Rol</label>
                            <select name="role" class="w-full rounded-2xl border border-slate-200 px-4 py-2">
                                <option value="member">Member</option>
                                <option value="admin">Admin</option>
                                <option value="owner">Owner</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full rounded-2xl bg-gradient-to-r from-indigo-500 to-violet-500 px-4 py-3 text-sm font-semibold text-white">Enviar invitación</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
