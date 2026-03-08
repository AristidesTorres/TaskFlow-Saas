<x-guest-layout>
    <div class="space-y-6 text-white">
        <div>
            <p class="text-sm uppercase tracking-[0.4em] text-indigo-300">Bienvenido</p>
            <h2 class="mt-2 text-3xl font-semibold">Accede a tu espacio TaskFlow</h2>
            <p class="mt-3 text-sm text-indigo-100/80">Centraliza workspaces, proyectos y tareas en una sola vista multi-tenant.</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div class="space-y-2">
                <label for="email" class="text-sm font-medium text-indigo-100">Correo</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus
                    class="w-full rounded-2xl border border-white/10 bg-white/5 text-white placeholder-white/40 px-4 py-3 focus:border-indigo-400 focus:ring-indigo-400" placeholder="tu@empresa.com" />
                <x-input-error :messages="$errors->get('email')" class="text-rose-300" />
            </div>

            <div class="space-y-2">
                <div class="flex items-center justify-between text-sm text-indigo-100">
                    <label for="password" class="font-medium">Contraseña</label>
                    @if (Route::has('password.request'))
                        <a class="text-indigo-300 hover:text-white transition" href="{{ route('password.request') }}">
                            ¿Olvidaste tu contraseña?
                        </a>
                    @endif
                </div>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="w-full rounded-2xl border border-white/10 bg-white/5 text-white placeholder-white/40 px-4 py-3 focus:border-indigo-400 focus:ring-indigo-400" placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password')" class="text-rose-300" />
            </div>

            <div class="flex items-center justify-between text-sm text-indigo-100">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="remember" id="remember_me" class="rounded border-white/30 bg-transparent text-indigo-400 focus:ring-indigo-400">
                    Recuérdame
                </label>
                <span class="text-white/50">Protegido con 2FA próximamente</span>
            </div>

            <button type="submit" class="w-full inline-flex justify-center rounded-2xl bg-gradient-to-r from-indigo-400 to-violet-500 px-6 py-3 font-semibold text-white shadow-lg shadow-indigo-500/30 hover:scale-[1.01] transition">
                Entrar
            </button>

            <p class="text-center text-sm text-indigo-100/70">
                ¿Aún no tienes cuenta?
                <a href="{{ route('register') }}" class="font-semibold text-white hover:text-indigo-200">Crea un workspace</a>
            </p>
        </form>
    </div>
</x-guest-layout>
