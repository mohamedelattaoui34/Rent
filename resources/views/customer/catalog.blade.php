@extends('layouts.portal')

@section('title', 'Catalogue des voitures')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-coral">Espace client</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-[-0.045em]">Catalogue des voitures</h1>
            <p class="mt-2 text-sm text-slate-500">Filtrez les véhicules, puis appelez l’agence pour réserver.</p>
        </div>
        <a href="tel:0666421345" class="rounded-full bg-ink px-5 py-3 text-xs font-semibold text-white transition hover:opacity-85">Appeler le 06 66 42 13 45</a>
    </div>

    <form method="GET" action="{{ route('dashboard.catalog') }}" class="mt-6 grid gap-3 rounded-2xl border border-line bg-white p-4 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_0.7fr_0.8fr_auto] lg:items-end">
        <div>
            <label for="filter-q" class="mb-1.5 block text-[10px] font-semibold text-slate-600">Recherche</label>
            <input id="filter-q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Modèle ou catégorie" class="w-full rounded-lg bg-mist px-3 py-2.5 text-xs outline-none focus:ring-2 focus:ring-black/10">
        </div>
        <div>
            <label for="filter-category" class="mb-1.5 block text-[10px] font-semibold text-slate-600">Catégorie</label>
            <select id="filter-category" name="category" class="w-full rounded-lg bg-mist px-3 py-2.5 text-xs outline-none focus:ring-2 focus:ring-black/10">
                <option value="">Toutes</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $category }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="filter-seats" class="mb-1.5 block text-[10px] font-semibold text-slate-600">Places min.</label>
            <select id="filter-seats" name="seats" class="w-full rounded-lg bg-mist px-3 py-2.5 text-xs outline-none focus:ring-2 focus:ring-black/10">
                <option value="">Toutes</option>
                @foreach ([2, 4, 5, 7] as $seats)
                    <option value="{{ $seats }}" @selected((int) ($filters['seats'] ?? 0) === $seats)>{{ $seats }}+</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="filter-price" class="mb-1.5 block text-[10px] font-semibold text-slate-600">Budget max. / jour</label>
            <input id="filter-price" name="max_price" type="number" min="1" step="1" value="{{ $filters['max_price'] ?? '' }}" placeholder="€" class="w-full rounded-lg bg-mist px-3 py-2.5 text-xs outline-none focus:ring-2 focus:ring-black/10">
        </div>
        <div class="flex gap-2">
            <button class="flex-1 rounded-full bg-ink px-4 py-2.5 text-xs font-semibold text-white transition hover:opacity-85">Filtrer</button>
            <a href="{{ route('dashboard.catalog') }}" class="rounded-full bg-mist px-4 py-2.5 text-xs font-semibold text-slate-600">Effacer</a>
        </div>
    </form>

    @if ($vehicles->isEmpty())
        <p class="mt-5 rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-sm text-slate-500">Aucune voiture ne correspond à ces filtres.</p>
    @else
        <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($vehicles as $vehicle)
                <article class="group overflow-hidden rounded-2xl border border-line bg-white transition hover:-translate-y-1 hover:shadow-card">
                    <div class="relative h-48 overflow-hidden bg-slate-100">
                        <img src="{{ $vehicle->image_url }}" alt="{{ $vehicle->name }}" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-[1.04]">
                        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1.5 text-[9px] font-semibold text-slate-700 backdrop-blur">{{ $vehicle->category }}</span>
                    </div>
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h2 class="text-sm font-semibold">{{ $vehicle->name }}</h2>
                                <p class="mt-1 text-[10px] text-slate-500">{{ $vehicle->transmission }} · {{ $vehicle->fuel }}</p>
                            </div>
                            <p class="shrink-0 text-right"><strong class="text-sm">{{ number_format((float) $vehicle->price_per_day, 0, ',', ' ') }} €</strong><span class="block text-[9px] text-slate-400">par jour</span></p>
                        </div>
                        @if ($vehicle->description)
                            <p class="mt-3 text-[10px] leading-4 text-slate-500">{{ $vehicle->description }}</p>
                        @endif
                        <div class="mt-4 flex items-center justify-between border-t border-line pt-3">
                            <span class="text-[10px] text-slate-500">{{ $vehicle->seats }} places</span>
                            <a href="tel:0666421345" class="rounded-full bg-ink px-4 py-2.5 text-[9px] font-semibold text-white transition hover:opacity-85">Appeler pour réserver</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
