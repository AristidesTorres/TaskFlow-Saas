@php
    use App\Support\TenantContext;

    $currentWorkspace = TenantContext::get();
    $currentWorkspaceRole = TenantContext::role();
    $workspaceActive = request()->routeIs('workspaces.*');
    $workspaces = $navigationWorkspaces ?? collect();
@endphp

<nav x-data="{ open: false }" class="bg-slate-950 border-b border-white/10 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-indigo-200">
                    <x-application-logo class="block h-8 w-auto fill-current text-white" />
                    <span class="font-semibold tracking-wide">TaskFlow</span>
                </a>

                <div class="hidden sm:flex items-center gap-4">
                    <a href="{{ route('dashboard') }}" class="text-sm font-medium {{ request()->routeIs('dashboard') ? 'text-white' : 'text-white/60 hover:text-white' }}">
                        Overview
                    </a>

                    @if($workspaces->isNotEmpty())
                        <x-dropdown align="left" width="64">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center gap-2 rounded-full border border-white/15 px-3 py-1.5 text-sm text-white/80 hover:text-white">
                                    <span>{{ $currentWorkspace?->name ?? 'Selecciona workspace' }}</span>
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-4 py-2 text-xs uppercase tracking-widest text-gray-400">Workspaces</div>
                                @foreach($workspaces as $workspace)
                                    <x-dropdown-link :href="route('workspaces.dashboard', $workspace)" :class="$currentWorkspace && $workspace->is($currentWorkspace) ? 'bg-indigo-50 text-indigo-700' : ''">
                                        <div>
                                            <p class="font-medium">{{ $workspace->name }}</p>
                                            <p class="text-xs text-gray-500">Rol: {{ ucfirst($workspace->pivot->role ?? 'member') }}</p>
                                        </div>
                                    </x-dropdown-link>
                                @endforeach
                            </x-slot>
                        </x-dropdown>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex items-center gap-4">
                @if($currentWorkspace)
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs uppercase tracking-widest text-indigo-200">
                        <span class="size-1.5 rounded-full bg-emerald-300"></span>
                        {{ strtoupper($currentWorkspaceRole ?? 'member') }} MODE
                    </span>
                @endif

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-medium text-white hover:bg-white/20">
                            <div>
                                <p class="text-sm font-semibold">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-white/60">{{ Auth::user()->email }}</p>
                            </div>
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault();this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-white/70 hover:text-white hover:bg-white/10 focus:outline-none focus:bg-white/10">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-white/10 bg-slate-900/60 backdrop-blur">
        <div class="px-4 pt-4 pb-2 space-y-2">
            <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/5' }}">
                Overview
            </a>

            @if($workspaces->isNotEmpty())
                <div class="rounded-2xl border border-white/10 p-3">
                    <p class="text-xs uppercase tracking-widest text-white/60 mb-2">Workspaces</p>
                    <div class="space-y-1">
                        @foreach($workspaces as $workspace)
                            <a href="{{ route('workspaces.dashboard', $workspace) }}" class="block rounded-lg px-3 py-2 text-sm {{ $currentWorkspace && $workspace->is($currentWorkspace) ? 'bg-white/10 text-white' : 'text-white/70 hover:bg-white/5' }}">
                                <span class="font-medium">{{ $workspace->name }}</span>
                                <span class="block text-xs text-white/50">Rol: {{ ucfirst($workspace->pivot->role ?? 'member') }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="border-t border-white/10 px-4 py-4">
            <div class="text-sm font-medium text-white">{{ Auth::user()->name }}</div>
            <div class="text-xs text-white/60">{{ Auth::user()->email }}</div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm text-white/70 hover:bg-white/10">{{ __('Profile') }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-lg px-3 py-2 text-left text-sm text-white/70 hover:bg-white/10">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
