@extends('layouts.portal')

@section('title', 'Modifier une voiture')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.vehicles.index') }}" class="text-xs font-semibold text-slate-500 hover:text-ink">← Retour au catalogue</a>
        <h1 class="mt-3 text-3xl font-semibold tracking-[-0.045em]">Modifier {{ $vehicle->name }}</h1>
        <p class="mt-2 text-sm text-slate-500">Mettez à jour le prix, les caractéristiques ou la visibilité.</p>
        @include('admin.vehicles.form')
    </div>
@endsection
