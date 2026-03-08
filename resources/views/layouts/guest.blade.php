<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-950 text-white">
        <div class="min-h-screen flex flex-col lg:flex-row">
            <section class="hidden lg:flex lg:w-1/2 items-center justify-center bg-gradient-to-br from-indigo-500 via-purple-500 to-slate-900 p-12">
                <div class="max-w-md space-y-6">
                    <p class="inline-flex items-center gap-2 text-sm uppercase tracking-[0.3em] text-indigo-100">
                        <span class="size-2 rounded-full bg-white/70"></span>
                        TaskFlow SaaS
                    </p>
                    <h1 class="text-4xl font-semibold leading-tight text-white">
                        Gestiona tus proyectos multi-tenant con un tablero moderno y colaborativo.
                    </h1>
                    <p class="text-indigo-50/90">
                        Consolida equipos, workspaces y tareas en un mismo lugar. Diseñado para flujos tipo Trello/Jira con reportes de productividad.
                    </p>
                </div>
            </section>

            <section class="flex-1 flex items-center justify-center bg-slate-900 px-6 py-12 sm:px-12">
                <div class="w-full max-w-md">
                    <a href="/" class="inline-flex items-center gap-2 text-indigo-200">
                        <span class="text-lg font-semibold tracking-wide">TaskFlow</span>
                    </a>

                    <div class="mt-8 bg-white/5 rounded-3xl border border-white/10 shadow-2xl backdrop-blur px-8 py-10">
                        {{ $slot }}
                    </div>
                </div>
            </section>
        </div>
    </body>
</html>
