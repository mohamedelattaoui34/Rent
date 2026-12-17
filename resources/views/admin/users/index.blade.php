@extends('layouts.portal')

@section('title', 'Gestion des clients')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-coral">Administration</p>
            <h1 class="mt-1 text-3xl font-semibold tracking-[-0.045em]">Comptes utilisateurs</h1>
            <p class="mt-2 text-sm text-slate-500">Consultez et mettez à jour les comptes de l’agence.</p>
        </div>
        <span class="rounded-full bg-white px-4 py-2 text-xs font-semibold text-slate-600">{{ $users->total() }} comptes</span>
    </div>

    <div class="mt-6 overflow-hidden rounded-2xl border border-line bg-white">
        <div class="hidden grid-cols-[1.2fr_1.5fr_0.7fr_auto] gap-4 border-b border-line bg-mist px-5 py-3 text-[9px] font-semibold uppercase tracking-wider text-slate-500 sm:grid">
            <span>Nom</span><span>E-mail</span><span>Type</span><span>Actions</span>
        </div>
        @forelse ($users as $user)
            <div class="grid gap-3 border-b border-line p-4 last:border-b-0 sm:grid-cols-[1.2fr_1.5fr_0.7fr_auto] sm:items-center sm:gap-4 sm:px-5">
                <div class="font-semibold text-sm">{{ $user->name }}</div>
                <div class="break-all text-xs text-slate-500">{{ $user->email }}</div>
                <div>
                    @if ($user->is_admin)
                        <span class="rounded-full bg-ink px-2.5 py-1 text-[9px] font-semibold text-white">Administrateur</span>
                    @else
                        <span class="rounded-full bg-mist px-2.5 py-1 text-[9px] font-semibold text-slate-600">Client</span>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.users.edit', $user) }}" class="text-xs font-semibold text-slate-700 underline underline-offset-4">Modifier</a>
                    @if (! $user->is_admin)
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Supprimer ce compte et ses réservations ?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-xs font-semibold text-red-600 underline underline-offset-4">Supprimer</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <p class="p-5 text-sm text-slate-500">Aucun utilisateur enregistré.</p>
        @endforelse
    </div>

    <div class="mt-5">{{ $users->links() }}</div>
@endsection
