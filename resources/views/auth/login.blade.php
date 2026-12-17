@extends('auth.layout')

@section('title', 'Connexion')

@section('auth-card')
    <h1 class="mt-2 text-2xl font-semibold tracking-[-0.045em] sm:mt-3 sm:text-[2.1rem]">Ravi de vous revoir.</h1>
    <p class="mt-1 text-xs leading-5 text-slate-500 sm:mt-2 sm:text-sm sm:leading-6">Connectez-vous pour retrouver vos réservations et reprendre la route.</p>

    <form method="POST" action="{{ route('login.store') }}" class="mt-5 space-y-4 sm:mt-8 sm:space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-1.5 block text-[11px] font-semibold text-slate-700 sm:mb-2 sm:text-xs">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="vous@exemple.fr" required autofocus autocomplete="email"
                class="w-full rounded-xl border border-transparent bg-mist px-4 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-slate-300 focus:bg-white focus:ring-4 focus:ring-black/5 sm:py-3.5"
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p id="email-error" class="mt-2 flex items-start gap-2 text-xs leading-5 text-red-600">
                    <span aria-hidden="true">!</span>{{ $message }}
                </p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1.5 block text-[11px] font-semibold text-slate-700 sm:mb-2 sm:text-xs">Mot de passe</label>
            <input id="password" name="password" type="password" placeholder="Votre mot de passe" required autocomplete="current-password"
                class="w-full rounded-xl border border-transparent bg-mist px-4 py-2.5 text-sm outline-none transition placeholder:text-slate-400 focus:border-slate-300 focus:bg-white focus:ring-4 focus:ring-black/5 sm:py-3.5">
        </div>

        <div class="flex items-center justify-between gap-3">
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input name="remember" type="checkbox" value="1" class="size-4 rounded border-line accent-black">
                Se souvenir de moi
            </label>
            <span class="text-[10px] text-slate-400">Accès sécurisé</span>
        </div>

        <button type="submit" class="group flex w-full items-center justify-between rounded-full bg-ink px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-black/10 transition hover:bg-[#303030] sm:py-3.5">
            Se connecter
            <span class="grid size-7 place-items-center rounded-full bg-white/15 transition group-hover:translate-x-0.5 sm:size-8" aria-hidden="true">→</span>
        </button>
    </form>

    <p class="mt-4 text-center text-[11px] text-slate-500 sm:mt-7 sm:text-xs">
        Nouveau chez nous ?
        <a href="{{ route('register') }}" class="ml-1 font-semibold text-ink underline decoration-coral decoration-2 underline-offset-4">Créer un compte</a>
    </p>
@endsection
