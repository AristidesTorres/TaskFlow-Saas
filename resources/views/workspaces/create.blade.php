<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.4em] text-indigo-400">Nuevo workspace</p>
                <h2 class="text-3xl font-semibold text-slate-900">Configura tu espacio TaskFlow</h2>
                <p class="text-sm text-slate-500">Agrupa proyectos, miembros y tableros bajo un mismo contexto.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            @if ($errors->any())
                <div class="rounded-3xl border border-rose-200 bg-rose-50 px-6 py-4 text-sm text-rose-700">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="rounded-3xl bg-white p-8 shadow-sm">
                <h3 class="text-xl font-semibold text-slate-900">Crear un workspace</h3>
                <p class="mt-2 text-sm text-slate-500">Serás el owner inicial y podrás invitar a tu equipo después.</p>

                <form method="POST" action="{{ route('workspaces.store') }}" class="mt-6 space-y-4">
                    @csrf
                    <div class="space-y-1">
                        <label for="name" class="text-sm text-slate-600">Nombre del workspace</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                            class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-base text-slate-900" placeholder="Ej. Squad Growth" />
                    </div>
                    <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-indigo-500 to-violet-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/30">
                        Crear workspace
                    </button>
                </form>
            </div>

            @if ($workspaces->isNotEmpty())
                <div class="rounded-3xl bg-white p-8 shadow-sm">
                    <h3 class="text-xl font-semibold text-slate-900">Tus workspaces actuales</h3>
                    <p class="mt-2 text-sm text-slate-500">Selecciona uno para ir al dashboard.</p>

                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        @foreach ($workspaces as $workspace)
                            <a href="{{ route('workspaces.dashboard', $workspace) }}"
                                class="rounded-2xl border border-slate-100 px-5 py-4 transition hover:border-indigo-200 hover:bg-indigo-50">
                                <p class="text-base font-semibold text-slate-900">{{ $workspace->name }}</p>
                                <p class="text-sm text-slate-500">/{{ $workspace->slug }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
