@extends('layouts.portal')

@section('title', 'Administration')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-coral">Administration</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-[-0.045em] sm:text-4xl">Vue d’ensemble</h1>
            <p class="mt-2 text-sm text-slate-500">Gérez l’agence, son catalogue et les demandes de réservation.</p>
        </div>
        <a href="{{ route('admin.reservations.create') }}" class="rounded-full bg-ink px-5 py-3 text-xs font-semibold text-white transition hover:opacity-85">+ Nouvelle réservation</a>
    </div>

    <div class="mt-7 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('admin.users.index') }}" class="rounded-2xl border border-line bg-white p-5 transition hover:shadow-card">
            <p class="text-[10px] font-medium text-slate-500">Clients</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight">{{ $stats['users'] }}</p>
            <p class="mt-3 text-[10px] font-semibold text-slate-600">Gérer les comptes →</p>
        </a>
        <a href="{{ route('admin.vehicles.index') }}" class="rounded-2xl border border-line bg-white p-5 transition hover:shadow-card">
            <p class="text-[10px] font-medium text-slate-500">Voitures disponibles</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight">{{ $stats['vehicles'] }}</p>
            <p class="mt-3 text-[10px] font-semibold text-slate-600">Gérer le catalogue →</p>
        </a>
        <a href="{{ route('admin.reservations.index') }}" class="rounded-2xl border border-line bg-white p-5 transition hover:shadow-card">
            <p class="text-[10px] font-medium text-slate-500">Réservations enregistrées</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight">{{ $stats['reservations'] }}</p>
            <p class="mt-3 text-[10px] font-semibold text-slate-600">Consulter les réservations →</p>
        </a>
        <a href="{{ route('admin.reservations.index') }}" class="rounded-2xl border border-line bg-white p-5 transition hover:shadow-card">
            <p class="text-[10px] font-medium text-slate-500">En attente</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight">{{ $stats['pending'] }}</p>
            <p class="mt-3 text-[10px] font-semibold text-slate-600">Traiter les demandes →</p>
        </a>
    </div>

    <section class="mt-10">
        <div class="mb-4 flex items-center justify-between gap-3">
            <div>
                <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-slate-400">Activité récente</p>
                <h2 class="mt-1 text-xl font-semibold tracking-tight">Dernières réservations</h2>
            </div>
            <a href="{{ route('admin.reservations.index') }}" class="text-[10px] font-semibold text-slate-600 hover:text-ink">Tout voir →</a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-line bg-white">
            @forelse ($recentReservations as $reservation)
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line p-4 last:border-b-0">
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold">{{ $reservation->user->name }} <span class="font-normal text-slate-400">·</span> {{ $reservation->vehicle->name }}</p>
                        <p class="mt-1 text-[10px] text-slate-500">{{ $reservation->start_date->format('d/m/Y') }} — {{ $reservation->end_date->format('d/m/Y') }}</p>
                    </div>
                    <span class="rounded-full px-3 py-1 text-[9px] font-semibold
                        {{ $reservation->status === \App\Models\Reservation::STATUS_ACCEPTED ? 'bg-emerald-50 text-emerald-700' : '' }}
                        {{ $reservation->status === \App\Models\Reservation::STATUS_REFUSED ? 'bg-red-50 text-red-700' : '' }}
                        {{ $reservation->status === \App\Models\Reservation::STATUS_PENDING ? 'bg-amber-50 text-amber-700' : '' }}">
                        {{ $reservation->status === \App\Models\Reservation::STATUS_ACCEPTED ? 'Acceptée' : '' }}
                        {{ $reservation->status === \App\Models\Reservation::STATUS_REFUSED ? 'Refusée' : '' }}
                        {{ $reservation->status === \App\Models\Reservation::STATUS_PENDING ? 'En attente' : '' }}
                    </span>
                </div>
            @empty
                <p class="p-5 text-sm text-slate-500">Aucune réservation pour le moment.</p>
            @endforelse
        </div>
    </section>
@endsection
