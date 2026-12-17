<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f7f5">
    <title>Location — Louez la route autrement</title>
    @fonts
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-white text-ink antialiased">
    <header class="relative z-20 border-b border-black/5 bg-white/90 backdrop-blur">
        <nav class="site-container flex h-[68px] items-center justify-between" aria-label="Navigation principale">
            <a href="#" class="flex items-center gap-2 font-semibold tracking-tight" aria-label="Location, accueil">
                <span class="grid size-8 place-items-center rounded-full bg-ink text-white">
                    <svg viewBox="0 0 24 24" class="size-4" fill="none" aria-hidden="true">
                        <path d="M5 15.5 6.4 9.8A2.5 2.5 0 0 1 8.8 8h6.4a2.5 2.5 0 0 1 2.4 1.8l1.4 5.7M4.5 15.5h15v3h-15zM7 18.5v1m10-1v1M7.5 12h9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="text-sm">Location<span class="text-coral">.</span></span>
            </a>

            <div class="hidden items-center gap-8 text-xs font-medium text-slate-600 md:flex">
                <a class="transition hover:text-black" href="#vehicles">Nos véhicules</a>
                <a class="transition hover:text-black" href="#how-it-works">Comment ça marche</a>
                <a class="transition hover:text-black" href="#benefits">Pourquoi nous</a>
            </div>
            <div class="hidden items-center gap-3 md:flex">
                @auth
                    <span class="max-w-36 truncate text-xs font-medium text-slate-600">{{ auth()->user()->name }}</span>
                    <a href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('dashboard') }}" class="rounded-full px-3 py-2 text-xs font-semibold text-slate-600 hover:text-ink">Mon espace</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full border border-line px-4 py-2 text-xs font-medium transition hover:bg-mist">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-full px-4 py-2 text-xs font-medium text-slate-600 hover:text-black">Connexion</a>
                    <a href="{{ route('register') }}" class="rounded-full bg-ink px-5 py-2.5 text-xs font-semibold text-white transition hover:opacity-85">S’inscrire</a>
                @endauth
            </div>
            <button type="button" class="grid size-10 place-items-center rounded-full border border-line md:hidden" data-menu-button aria-expanded="false" aria-controls="mobile-menu" aria-label="Ouvrir le menu">
                <svg viewBox="0 0 24 24" class="size-5" fill="none" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
            </button>
        </nav>
        <div id="mobile-menu" class="site-container hidden space-y-1 pb-4 md:hidden" data-mobile-menu>
            <a class="block rounded-lg px-3 py-2 text-sm hover:bg-mist" href="#vehicles">Nos véhicules</a>
            <a class="block rounded-lg px-3 py-2 text-sm hover:bg-mist" href="#how-it-works">Comment ça marche</a>
            <a class="block rounded-lg px-3 py-2 text-sm hover:bg-mist" href="#benefits">Pourquoi nous</a>
            @auth
                <span class="block px-3 py-2 text-sm text-slate-500">{{ auth()->user()->name }}</span>
                <a class="block rounded-lg px-3 py-2 text-sm font-semibold hover:bg-mist" href="{{ auth()->user()->is_admin ? route('admin.dashboard') : route('dashboard') }}">Mon espace</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold hover:bg-mist">Déconnexion</button>
                </form>
            @else
                <a class="block rounded-lg bg-ink px-3 py-2 text-sm font-semibold text-white" href="{{ route('register') }}">S’inscrire</a>
            @endauth
        </div>
    </header>

    <main>
        <section class="bg-mist">
            <div class="site-container pb-14 pt-12 sm:pb-16 sm:pt-16 lg:pb-20 lg:pt-20">
                <div class="grid items-center gap-10 lg:grid-cols-[0.85fr_1.15fr] lg:gap-16">
                    <div class="max-w-xl">
                        <span class="inline-flex items-center gap-2 rounded-full border border-line bg-white px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-slate-600">
                            <span class="size-1.5 rounded-full bg-emerald-500"></span>
                            La location toute simple
                        </span>
                        <h1 class="mt-5 max-w-lg text-5xl font-semibold leading-[0.98] tracking-[-0.06em] sm:text-6xl lg:text-[4.25rem]">
                            La route est <span class="text-slate-400">à vous.</span>
                        </h1>
                        <p class="mt-5 max-w-md text-sm leading-6 text-slate-500">
                            Trouvez la voiture idéale pour votre prochaine escapade, votre déplacement ou simplement le plaisir de conduire.
                        </p>
                        <div class="mt-7 flex flex-wrap items-center gap-4">
                            <a href="#search" class="inline-flex items-center gap-3 rounded-full bg-ink px-5 py-3 text-xs font-semibold text-white transition hover:opacity-85">
                                Trouver ma voiture
                                <span aria-hidden="true">→</span>
                            </a>
                            <a href="#vehicles" class="text-xs font-medium text-slate-600 transition hover:text-black">Voir les modèles</a>
                        </div>
                        @if (auth()->check() && ! auth()->user()->is_admin)
                            <a href="tel:0666421345" class="mt-5 flex max-w-xs items-center gap-3 rounded-xl border border-line bg-white px-4 py-3 transition hover:border-slate-300">
                                <span class="grid size-9 place-items-center rounded-lg bg-mist text-slate-600">
                                    <svg viewBox="0 0 24 24" class="size-4" fill="none" aria-hidden="true">
                                        <path d="M7 3v3m10-3v3M4.5 9h15M6 5h12a1.5 1.5 0 0 1 1.5 1.5v12A1.5 1.5 0 0 1 18 20H6a1.5 1.5 0 0 1-1.5-1.5v-12A1.5 1.5 0 0 1 6 5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                </span>
                                <span>
                                    <span class="block text-xs font-semibold">Appelez notre agence</span>
                                    <span class="mt-0.5 block text-[10px] text-slate-500">06 66 42 13 45</span>
                                </span>
                            </a>
                        @elseif (auth()->check())
                            <a href="{{ route('admin.dashboard') }}" class="mt-5 flex max-w-xs items-center gap-3 rounded-xl border border-line bg-white px-4 py-3 text-xs font-semibold transition hover:border-slate-300">
                                Accéder à l’espace administrateur
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="mt-5 flex max-w-xs items-center gap-3 rounded-xl border border-line bg-white px-4 py-3 transition hover:border-slate-300">
                                <span class="grid size-9 place-items-center rounded-lg bg-mist text-slate-600" aria-hidden="true">→</span>
                                <span>
                                    <span class="block text-xs font-semibold">Connectez-vous pour appeler l’agence</span>
                                    <span class="mt-0.5 block text-[10px] text-slate-500">Connexion requise pour réserver</span>
                                </span>
                            </a>
                        @endif
                        <div class="mt-5 flex items-center gap-2 text-[10px] text-slate-500">
                            <span class="tracking-[0.2em] text-ink" aria-label="5 étoiles">★★★★★</span>
                            <span><strong class="font-semibold text-ink">4,8/5</strong> La liberté de prendre la route</span>
                        </div>
                    </div>

                    <div class="relative min-h-[300px] overflow-hidden rounded-[1.75rem] border-[6px] border-white bg-ink shadow-[0_24px_70px_rgba(23,23,23,0.18)] sm:min-h-[390px] lg:min-h-[440px]">
                        <img src="{{ asset('images/cars/panamera-hero.jpg') }}" alt="Berline sportive sur une route au coucher du soleil" class="absolute inset-0 size-full object-cover object-[50%_57%]">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/10 to-black/20"></div>
                        <div class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-black/25 px-3 py-2 text-[10px] font-medium text-white backdrop-blur-md sm:left-6 sm:top-6">
                            <span class="size-1.5 rounded-full bg-emerald-400"></span>
                            Votre prochain trajet
                        </div>
                        <div class="absolute inset-x-5 bottom-5 text-white sm:inset-x-7 sm:bottom-7">
                            <p class="text-[9px] font-semibold uppercase tracking-[0.18em] text-white/65">Location · sélection</p>
                            <h2 class="mt-2 max-w-md text-2xl font-semibold leading-tight tracking-[-0.04em] sm:text-3xl">Laissez la route vous surprendre.</h2>
                            <p class="mt-2 text-xs text-white/75">Des voitures qui donnent envie de partir.</p>
                        </div>
                    </div>
                </div>

                <form id="search" class="mt-12 grid gap-3 rounded-2xl border border-line bg-white p-4 shadow-card sm:grid-cols-2 sm:p-5 lg:mt-16 lg:grid-cols-[1.25fr_1fr_1fr_auto] lg:items-end" action="#vehicles">
                    <div class="sm:col-span-2 lg:col-span-1">
                        <label for="pickup-location" class="mb-2 block text-[9px] font-semibold uppercase tracking-[0.12em] text-slate-400">Votre prochaine location</label>
                        <span class="mb-2 block text-sm font-semibold">Où souhaitez-vous aller ?</span>
                        <div class="flex items-center gap-2 rounded-lg bg-mist px-3 py-2.5">
                            <svg viewBox="0 0 24 24" class="size-4 shrink-0 text-slate-400" fill="none" aria-hidden="true">
                                <path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.5"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.5"/>
                            </svg>
                            <input id="pickup-location" name="location" type="text" placeholder="Ville ou agence" class="w-full bg-transparent text-xs outline-none placeholder:text-slate-400" autocomplete="address-level2">
                        </div>
                    </div>
                    <div>
                        <label for="pickup-date" class="mb-2 block text-[9px] font-semibold uppercase tracking-[0.12em] text-slate-400">Départ</label>
                        <input id="pickup-date" name="pickup" type="date" required class="date-input w-full rounded-lg bg-mist px-3 py-3 text-xs text-slate-600 outline-none focus:ring-2 focus:ring-black/10">
                    </div>
                    <div>
                        <label for="return-date" class="mb-2 block text-[9px] font-semibold uppercase tracking-[0.12em] text-slate-400">Retour</label>
                        <input id="return-date" name="return" type="date" required class="date-input w-full rounded-lg bg-mist px-3 py-3 text-xs text-slate-600 outline-none focus:ring-2 focus:ring-black/10">
                    </div>
                    <button type="submit" class="inline-flex h-[42px] items-center justify-center gap-3 rounded-full bg-ink px-5 text-xs font-semibold text-white transition hover:opacity-85">
                        Rechercher <span aria-hidden="true">→</span>
                    </button>
                </form>
            </div>
        </section>

        <section id="vehicles" class="site-container py-16 sm:py-20 lg:py-24">
            <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-slate-400">Choisissez votre trajet</p>
                    <h2 class="mt-2 text-3xl font-semibold tracking-[-0.045em] sm:text-4xl">À la une cette semaine</h2>
                    <p class="mt-2 text-xs text-slate-500">Des modèles sélectionnés pour toutes vos envies.</p>
                </div>
                <a href="#search" class="mb-1 text-[10px] font-semibold text-ink transition hover:opacity-70">Voir tous les véhicules <span aria-hidden="true">→</span></a>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($vehicles as $vehicle)
                    <article class="group overflow-hidden rounded-2xl border border-line bg-white transition duration-300 hover:-translate-y-1 hover:shadow-card">
                        <div class="relative h-52 overflow-hidden bg-mist">
                            <img src="{{ $vehicle->image_url }}" alt="{{ $vehicle->name }}" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-[1.04]">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-black/5"></div>
                            <span class="absolute left-4 top-4 rounded-full border border-white/70 bg-white/90 px-3 py-1.5 text-[9px] font-semibold text-slate-700 backdrop-blur">{{ $vehicle->category }}</span>
                        </div>
                        <div class="p-4">
                            <h3 class="text-sm font-semibold">{{ $vehicle->name }}</h3>
                            <p class="mt-1 text-[10px] text-slate-500">{{ $vehicle->transmission }} · {{ $vehicle->fuel }}</p>
                            @if ($vehicle->description)
                                <p class="mt-3 line-clamp-2 text-[10px] leading-4 text-slate-500">{{ $vehicle->description }}</p>
                            @else
                                <p class="mt-3 text-[10px] text-slate-500">{{ $vehicle->seats }} places</p>
                            @endif
                            <div class="mt-4 flex items-center justify-between border-t border-line pt-3">
                                <p><strong class="text-sm">{{ number_format((float) $vehicle->price_per_day, 0, ',', ' ') }} €</strong><span class="text-[10px] text-slate-400"> /jour</span></p>
                                @if (auth()->check() && ! auth()->user()->is_admin)
                                    <a href="tel:0666421345" class="rounded-full bg-mist px-3 py-2 text-[9px] font-semibold transition hover:bg-black hover:text-white">Appeler pour réserver</a>
                                @elseif (auth()->check())
                                    <a href="{{ route('admin.dashboard') }}" class="rounded-full bg-mist px-3 py-2 text-[9px] font-semibold transition hover:bg-black hover:text-white">Espace admin</a>
                                @else
                                    <a href="{{ route('login') }}" class="rounded-full bg-mist px-3 py-2 text-[9px] font-semibold transition hover:bg-black hover:text-white">Connectez-vous</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-sm text-slate-500 sm:col-span-2 lg:col-span-3">
                        Aucun véhicule n’est disponible pour le moment.
                        @if (auth()->check() && ! auth()->user()->is_admin)
                            Appelez l’agence au <a href="tel:0666421345" class="font-semibold text-ink underline underline-offset-2">06 66 42 13 45</a>.
                        @elseif (! auth()->check())
                            <a href="{{ route('login') }}" class="font-semibold text-ink underline underline-offset-2">Connectez-vous pour appeler l’agence.</a>
                        @endif
                    </p>
                @endforelse
            </div>
        </section>

        <section id="how-it-works" class="bg-mist py-16 sm:py-20">
            <div class="site-container">
                <div class="grid gap-8 lg:grid-cols-[0.75fr_1.25fr] lg:items-end">
                    <div>
                        <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-slate-400">Simple et sans surprise</p>
                        <h2 class="mt-2 max-w-md text-3xl font-semibold leading-tight tracking-[-0.045em] sm:text-4xl">Trois étapes. Et vous voilà partis.</h2>
                        <p class="mt-3 max-w-sm text-xs leading-5 text-slate-500">Quelques clics suffisent pour choisir votre voiture et préparer votre prochaine virée.</p>
                        <a href="#search" class="mt-5 inline-flex items-center gap-3 rounded-full bg-ink px-5 py-3 text-[10px] font-semibold text-white transition hover:opacity-85">Commencer maintenant <span aria-hidden="true">→</span></a>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-3">
                        <article class="rounded-2xl border border-line bg-white p-5 sm:min-h-40">
                            <span class="text-[9px] font-semibold tracking-widest text-coral">01</span>
                            <h3 class="mt-5 text-sm font-semibold">Choisissez</h3>
                            <p class="mt-2 text-[10px] leading-4 text-slate-500">Trouvez le véhicule qui correspond à vos envies et à votre budget.</p>
                        </article>
                        <article class="rounded-2xl border border-line bg-white p-5 sm:min-h-40">
                            <span class="text-[9px] font-semibold tracking-widest text-coral">02</span>
                            <h3 class="mt-5 text-sm font-semibold">Réservez</h3>
                            <p class="mt-2 text-[10px] leading-4 text-slate-500">Confirmez votre réservation en quelques clics, simplement.</p>
                        </article>
                        <article class="rounded-2xl border border-line bg-white p-5 sm:min-h-40">
                            <span class="text-[9px] font-semibold tracking-widest text-coral">03</span>
                            <h3 class="mt-5 text-sm font-semibold">Partez</h3>
                            <p class="mt-2 text-[10px] leading-4 text-slate-500">Récupérez votre voiture et profitez de la route.</p>
                        </article>
                    </div>
                </div>

                <div id="benefits" class="mt-12 flex flex-col gap-6 rounded-3xl bg-ink px-6 py-8 text-white sm:flex-row sm:items-center sm:justify-between sm:px-10 sm:py-9">
                    <div>
                        <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-white/50">L'aventure vous attend</p>
                        <h2 class="mt-2 text-2xl font-semibold tracking-[-0.04em] sm:text-3xl">La bonne voiture change tout.</h2>
                        <p class="mt-2 max-w-lg text-xs leading-5 text-white/60">Choisissez votre prochaine escapade et laissez-nous vous accompagner à chaque étape.</p>
                    </div>
                    <a href="#search" class="inline-flex shrink-0 items-center justify-center gap-3 rounded-full bg-white px-5 py-3 text-[10px] font-semibold text-ink transition hover:bg-black hover:text-white">C'est parti <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-container flex flex-wrap items-center justify-between gap-3 py-5 text-[9px] text-slate-500">
        <a href="#" class="flex items-center gap-2 font-semibold text-ink"><span class="grid size-6 place-items-center rounded-full bg-ink text-white">⌁</span> Location<span class="text-coral">.</span></a>
        <p>© {{ date('Y') }} Location. Tous droits réservés.</p>
    </footer>
</body>
</html>
