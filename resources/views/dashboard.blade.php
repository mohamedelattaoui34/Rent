@extends('layouts.portal')

@section('title', 'Mon espace')

@section('content')
    <section class="grid gap-6 overflow-hidden rounded-3xl bg-ink p-6 text-white sm:grid-cols-[1fr_auto] sm:items-center sm:p-9">
        <div>
            <p class="text-[9px] font-semibold uppercase tracking-[0.18em] text-white/55">Espace client</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-[-0.045em] sm:text-4xl">Bonjour {{ auth()->user()->name }}.</h1>
            <p class="mt-2 max-w-xl text-xs leading-5 text-white/65 sm:text-sm">Retrouvez ici le résumé de votre espace et accédez séparément à vos réservations ou au catalogue.</p>
        </div>
        <a href="tel:0666421345" class="inline-flex items-center justify-center gap-3 rounded-full bg-white px-5 py-3 text-xs font-semibold text-ink transition hover:bg-mist">
            Appeler le 06 66 42 13 45 <span aria-hidden="true">↗</span>
        </a>
    </section>

    <section class="mt-7 grid gap-3 sm:grid-cols-3">
        <a href="{{ route('dashboard.reservations') }}" class="rounded-2xl border border-line bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-card">
            <p class="text-[10px] font-medium text-slate-500">Mes réservations</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight">{{ $reservationCount }}</p>
            <span class="mt-3 inline-block text-[10px] font-semibold text-slate-600">Consulter mes réservations →</span>
        </a>
        <a href="{{ route('dashboard.reservations') }}" class="rounded-2xl border border-line bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-card">
            <p class="text-[10px] font-medium text-slate-500">Réservations acceptées</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight">{{ $acceptedReservationCount }}</p>
            <span class="mt-3 inline-block text-[10px] font-semibold text-slate-600">Voir les décisions →</span>
        </a>
        <a href="{{ route('dashboard.catalog') }}" class="rounded-2xl border border-line bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-card">
            <p class="text-[10px] font-medium text-slate-500">Voitures disponibles au catalogue</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight">{{ $vehicleCount }}</p>
            <span class="mt-3 inline-block text-[10px] font-semibold text-slate-600">Parcourir les voitures →</span>
        </a>
    </section>

    <section class="mt-7 rounded-2xl border border-line bg-white p-5 sm:p-7">
        <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-coral">Une question ?</p>
        <h2 class="mt-1 text-xl font-semibold tracking-[-0.035em]">Appelez notre agence pour organiser votre réservation.</h2>
        <p class="mt-2 text-xs leading-5 text-slate-500">Un administrateur vérifiera les disponibilités et vous informera de la décision dans votre espace.</p>
        <a href="tel:0666421345" class="mt-4 inline-flex rounded-full bg-ink px-5 py-3 text-xs font-semibold text-white transition hover:opacity-85">06 66 42 13 45</a>
    </section>
@endsection
