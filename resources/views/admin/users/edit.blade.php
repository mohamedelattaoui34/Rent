@extends('layouts.portal')

@section('title', 'Modifier un compte')

@section('content')
    <div class="mx-auto max-w-xl">
        <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-slate-500 hover:text-ink">← Retour aux comptes</a>
        <h1 class="mt-3 text-3xl font-semibold tracking-[-0.045em]">Modifier le compte</h1>
        <p class="mt-2 text-sm text-slate-500">Mettez à jour le nom ou l’adresse e-mail de {{ $user->name }}.</p>

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="mt-6 space-y-4 rounded-2xl border border-line bg-white p-5 sm:p-7">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="mb-1.5 block text-xs font-semibold">Nom complet</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">
                @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="email" class="mb-1.5 block text-xs font-semibold">Adresse e-mail</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">
                @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <button class="rounded-full bg-ink px-5 py-3 text-xs font-semibold text-white">Enregistrer les modifications</button>
        </form>
    </div>
@endsection
