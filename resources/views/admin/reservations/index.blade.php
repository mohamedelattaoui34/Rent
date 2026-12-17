@extends('layouts.portal')

@section('title', 'Gestion des réservations')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-coral">Administration</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-[-0.045em]">Réservations</h1>
            <p class="mt-2 text-sm text-slate-500">Vérifiez les dates et communiquez le statut au client.</p>
        </div>
        <a href="{{ route('admin.reservations.create') }}" class="rounded-full bg-ink px-5 py-3 text-xs font-semibold text-white transition hover:opacity-85">+ Nouvelle réservation</a>
    </div>

    <div class="mt-6 grid gap-3">
        @forelse ($reservations as $reservation)
            <article class="grid gap-4 rounded-2xl border border-line bg-white p-4 sm:grid-cols-[1fr_auto] sm:items-center sm:p-5">
                <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                    <img src="{{ $reservation->vehicle->image_url }}" alt="" class="size-16 shrink-0 rounded-xl object-cover sm:size-20">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-sm font-semibold">{{ $reservation->user->name }}</h2>
                            @if ($reservation->status === \App\Models\Reservation::STATUS_ACCEPTED)
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[9px] font-semibold text-emerald-700">Acceptée</span>
                            @elseif ($reservation->status === \App\Models\Reservation::STATUS_REFUSED)
                                <span class="rounded-full bg-red-50 px-2.5 py-1 text-[9px] font-semibold text-red-700">Refusée</span>
                            @else
                                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[9px] font-semibold text-amber-700">En attente</span>
                            @endif
                        </div>
                        <p class="mt-1 truncate text-xs text-slate-600">{{ $reservation->vehicle->name }} · {{ $reservation->user->email }}</p>
                        <p class="mt-1 text-[10px] text-slate-500">{{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}</p>
                        @if ($reservation->admin_note)
                            <p class="mt-1 text-[10px] text-slate-500">Note : {{ $reservation->admin_note }}</p>
                        @endif
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.reservations.update', $reservation) }}" class="flex flex-wrap items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="admin_note" value="{{ $reservation->admin_note }}">
                    <label class="sr-only" for="status-{{ $reservation->id }}">Statut</label>
                    <select id="status-{{ $reservation->id }}" name="status" class="rounded-lg bg-mist px-3 py-2.5 text-xs outline-none focus:ring-2 focus:ring-black/10">
                        <option value="{{ \App\Models\Reservation::STATUS_ACCEPTED }}" @selected($reservation->status === \App\Models\Reservation::STATUS_ACCEPTED)>Accepter</option>
                        <option value="{{ \App\Models\Reservation::STATUS_REFUSED }}" @selected($reservation->status === \App\Models\Reservation::STATUS_REFUSED)>Refuser</option>
                    </select>
                    <button class="rounded-full border border-line px-4 py-2.5 text-xs font-semibold transition hover:bg-mist">Mettre à jour</button>
                </form>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-7 text-center">
                <p class="text-sm font-semibold">Pas encore de réservation</p>
                <p class="mt-1 text-xs text-slate-500">Après l’appel du client, créez sa réservation pour vérifier les dates.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $reservations->links() }}</div>
@endsection
