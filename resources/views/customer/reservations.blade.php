@extends('layouts.portal')

@section('title', 'Mes réservations')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-coral">Espace client</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-[-0.045em]">Mes réservations</h1>
            <p class="mt-2 text-sm text-slate-500">Retrouvez les dates et la décision de l’agence.</p>
        </div>
        <a href="{{ route('dashboard.catalog') }}" class="rounded-full bg-ink px-5 py-3 text-xs font-semibold text-white transition hover:opacity-85">Voir les voitures</a>
    </div>

    @if ($reservations->isEmpty())
        <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-8 text-center">
            <p class="text-sm font-semibold">Aucune réservation pour le moment.</p>
            <p class="mt-1 text-xs text-slate-500">Appelez l’agence pour planifier votre prochain trajet.</p>
            <a href="tel:0666421345" class="mt-4 inline-flex rounded-full bg-ink px-5 py-3 text-xs font-semibold text-white">Appeler le 06 66 42 13 45</a>
        </div>
    @else
        <div class="mt-6 grid gap-3 md:grid-cols-2">
            @foreach ($reservations as $reservation)
                <article class="flex gap-4 rounded-2xl border border-line bg-white p-3 sm:p-4">
                    <img src="{{ $reservation->vehicle->image_url }}" alt="" class="size-20 shrink-0 rounded-xl object-cover sm:size-24">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h2 class="truncate text-sm font-semibold">{{ $reservation->vehicle->name }}</h2>
                            @if ($reservation->status === \App\Models\Reservation::STATUS_ACCEPTED)
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[9px] font-semibold text-emerald-700">Acceptée</span>
                            @elseif ($reservation->status === \App\Models\Reservation::STATUS_REFUSED)
                                <span class="rounded-full bg-red-50 px-2.5 py-1 text-[9px] font-semibold text-red-700">Refusée</span>
                            @else
                                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[9px] font-semibold text-amber-700">En attente</span>
                            @endif
                        </div>
                        <p class="mt-1 text-[10px] text-slate-500">{{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}</p>
                        @if ($reservation->admin_note)
                            <p class="mt-2 line-clamp-2 text-[10px] text-slate-500">{{ $reservation->admin_note }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-5">{{ $reservations->links() }}</div>
    @endif
@endsection
