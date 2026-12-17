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
    <header class="site-container flex h-16 items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold tracking-tight">
            <span class="grid size-9 place-items-center rounded-full bg-ink text-white" aria-hidden="true">
                <svg viewBox="0 0 24 24" class="size-4" fill="none">
                    <path d="M5 15.5 6.4 9.8A2.5 2.5 0 0 1 8.8 8h6.4a2.5 2.5 0 0 1 2.4 1.8l1.4 5.7M4.5 15.5h15v3h-15zM7 18.5v1m10-1v1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
            <span class="text-sm">Location<span class="text-coral">.</span></span>
        </a>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full border border-line bg-white px-4 py-2.5 text-xs font-medium text-slate-600 transition hover:border-slate-300 hover:text-ink">
            <span aria-hidden="true">←</span> Retour à l’accueil
        </a>
    </header>

    <main class="site-container flex min-h-[calc(100svh-4rem)] items-center justify-center py-1 sm:py-5">
        <div class="grid w-full max-w-6xl overflow-hidden rounded-[1.5rem] border border-black/5 bg-white shadow-[0_30px_90px_rgba(23,23,23,0.12)] sm:rounded-[2rem] lg:min-h-[600px] lg:grid-cols-[1.05fr_0.95fr]">
            <aside class="relative min-h-[100px] overflow-hidden bg-ink sm:min-h-[300px] lg:min-h-full" aria-label="Une voiture sur la route">
                <img src="{{ asset('images/cars/panamera-hero.jpg') }}" alt="" class="absolute inset-0 size-full object-cover object-[50%_58%]">
                <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-black/10"></div>
                <div class="absolute left-4 top-3 inline-flex items-center gap-2 rounded-full border border-white/20 bg-black/25 px-2.5 py-1.5 text-[8px] font-medium text-white backdrop-blur-md sm:left-8 sm:top-8 sm:px-3 sm:py-2 sm:text-[9px]">
                    <span class="size-1.5 rounded-full bg-emerald-400"></span>
                    Une nouvelle façon de voyager
                </div>
                <div class="absolute inset-x-4 bottom-3 text-white sm:inset-x-9 sm:bottom-10 lg:inset-x-12 lg:bottom-12">
                    <p class="hidden text-[9px] font-semibold uppercase tracking-[0.2em] text-white/65 sm:block">Location · sélection</p>
                    <h2 class="mt-5 max-w-md text-xl font-semibold leading-tight tracking-[-0.045em] sm:mt-3 sm:text-4xl">La route vous attend.</h2>
                    <p class="mt-3 hidden max-w-sm text-xs leading-5 text-white/75 sm:block sm:text-sm">Le bon véhicule pour vos plus beaux détours.</p>
                    <div class="mt-6 hidden items-center gap-2 border-t border-white/20 pt-4 text-[10px] text-white/75 sm:flex">
                        <span class="tracking-[0.16em] text-white" aria-label="5 étoiles">★★★★★</span>
                        <span>Des trajets qui commencent simplement</span>
                    </div>
                </div>
            </aside>

            <section class="flex items-center px-5 py-4 sm:px-10 sm:py-8 lg:px-14">
                <div class="mx-auto w-full max-w-[410px]">
                    <p class="text-[8px] font-semibold uppercase tracking-[0.16em] text-coral sm:text-[9px]">Location, en toute simplicité</p>
                    @yield('auth-card')
                    <p class="mt-4 hidden items-center justify-center gap-2 border-t border-line pt-4 text-[10px] text-slate-400 sm:mt-5 sm:flex sm:pt-3">
                        <svg viewBox="0 0 20 20" class="size-3.5" fill="none" aria-hidden="true">
                            <path d="M5.5 8V6.2a4.5 4.5 0 0 1 9 0V8m-10 0h11v8h-11V8Z" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Vos informations restent protégées
                    </p>
                </div>
            </section>
        </div>
    </main>
</body>
</html>
