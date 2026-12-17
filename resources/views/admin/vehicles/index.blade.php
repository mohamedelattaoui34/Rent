@extends('layouts.portal')

@section('title', 'Gestion des voitures')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-coral">Administration</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-[-0.045em]">Catalogue des voitures</h1>
            <p class="mt-2 text-sm text-slate-500">Ajoutez des véhicules ou mettez à jour les informations de l’agence.</p>
        </div>
        <a href="{{ route('admin.vehicles.create') }}" class="rounded-full bg-ink px-5 py-3 text-xs font-semibold text-white transition hover:opacity-85">+ Ajouter une voiture</a>
    </div>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($vehicles as $vehicle)
            <article class="overflow-hidden rounded-2xl border border-line bg-white">
                <img src="{{ $vehicle->image_url }}" alt="" class="h-44 w-full object-cover">
                <div class="p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-semibold">{{ $vehicle->name }}</h2>
                            <p class="mt-1 text-[10px] text-slate-500">{{ $vehicle->category }} · {{ $vehicle->seats }} places</p>
                        </div>
                        @if ($vehicle->is_active)
                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[9px] font-semibold text-emerald-700">En ligne</span>
                        @else
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[9px] font-semibold text-slate-600">Masquée</span>
                        @endif
                    </div>
                    <p class="mt-3 text-lg font-semibold">{{ number_format((float) $vehicle->price_per_day, 0, ',', ' ') }} €<span class="text-[10px] font-normal text-slate-400"> /jour</span></p>
                    <div class="mt-4 flex items-center justify-between border-t border-line pt-3">
                        <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="text-xs font-semibold text-slate-700 underline underline-offset-4">Modifier</a>
                        @if (! $vehicle->reservations()->exists())
                            <form method="POST" action="{{ route('admin.vehicles.destroy', $vehicle) }}" onsubmit="return confirm('Supprimer ce véhicule ?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs font-semibold text-red-600 underline underline-offset-4">Supprimer</button>
                            </form>
                        @else
                            <span class="text-[9px] text-slate-400">Réservations liées</span>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <p class="rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-sm text-slate-500">Aucune voiture dans le catalogue.</p>
        @endforelse
    </div>

    <div class="mt-5">{{ $vehicles->links() }}</div>
@endsection
