<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f7f5">
    <title>@yield('title') — Location</title>
    @fonts
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-mist text-ink antialiased">
    <header class="border-b border-line bg-white">
        <div class="site-container flex h-16 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 font-semibold tracking-tight">
                <span class="grid size-8 place-items-center rounded-full bg-ink text-white" aria-hidden="true">⌁</span>
                <span class="text-sm">Location<span class="text-coral">.</span></span>
            </a>
            <div class="flex items-center gap-3">
                <span class="hidden max-w-40 truncate text-xs text-slate-500 sm:block">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="rounded-full border border-line px-3 py-2 text-[10px] font-semibold transition hover:bg-mist sm:px-4 sm:text-xs">Déconnexion</button>
                </form>
            </div>
        </div>
        <nav class="site-container flex gap-2 overflow-x-auto pb-3 text-[10px] font-semibold sm:text-xs" aria-label="Navigation de l’espace">
            @if (auth()->user()->is_admin)
                <a href="{{ route('admin.dashboard') }}" @class(['whitespace-nowrap rounded-full px-4 py-2', 'bg-ink text-white' => request()->routeIs('admin.dashboard'), 'text-slate-600 transition hover:bg-mist' => ! request()->routeIs('admin.dashboard')]) @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>Vue d’ensemble</a>
                <a href="{{ route('admin.reservations.index') }}" @class(['whitespace-nowrap rounded-full px-4 py-2', 'bg-ink text-white' => request()->routeIs('admin.reservations.*'), 'text-slate-600 transition hover:bg-mist' => ! request()->routeIs('admin.reservations.*')]) @if (request()->routeIs('admin.reservations.*')) aria-current="page" @endif>Réservations</a>
                <a href="{{ route('admin.vehicles.index') }}" @class(['whitespace-nowrap rounded-full px-4 py-2', 'bg-ink text-white' => request()->routeIs('admin.vehicles.*'), 'text-slate-600 transition hover:bg-mist' => ! request()->routeIs('admin.vehicles.*')]) @if (request()->routeIs('admin.vehicles.*')) aria-current="page" @endif>Voitures</a>
                <a href="{{ route('admin.users.index') }}" @class(['whitespace-nowrap rounded-full px-4 py-2', 'bg-ink text-white' => request()->routeIs('admin.users.*'), 'text-slate-600 transition hover:bg-mist' => ! request()->routeIs('admin.users.*')]) @if (request()->routeIs('admin.users.*')) aria-current="page" @endif>Clients</a>
            @else
                <a href="{{ route('dashboard') }}" @class(['whitespace-nowrap rounded-full px-4 py-2', 'bg-ink text-white' => request()->routeIs('dashboard'), 'text-slate-600 transition hover:bg-mist' => ! request()->routeIs('dashboard')]) @if (request()->routeIs('dashboard')) aria-current="page" @endif>Mon espace</a>
                <a href="{{ route('dashboard.reservations') }}" @class(['whitespace-nowrap rounded-full px-4 py-2', 'bg-ink text-white' => request()->routeIs('dashboard.reservations'), 'text-slate-600 transition hover:bg-mist' => ! request()->routeIs('dashboard.reservations')]) @if (request()->routeIs('dashboard.reservations')) aria-current="page" @endif>Mes réservations</a>
                <a href="{{ route('dashboard.catalog') }}" @class(['whitespace-nowrap rounded-full px-4 py-2', 'bg-ink text-white' => request()->routeIs('dashboard.catalog'), 'text-slate-600 transition hover:bg-mist' => ! request()->routeIs('dashboard.catalog')]) @if (request()->routeIs('dashboard.catalog')) aria-current="page" @endif>Catalogue</a>
            @endif
        </nav>
    </header>

    <main class="site-container py-7 sm:py-10">
        @if (session('status'))
            <div role="status" class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
