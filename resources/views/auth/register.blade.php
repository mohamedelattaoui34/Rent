@extends('auth.layout')

@section('title', 'Créer un compte')

@section('auth-card')
    <h1 class="mt-2 text-2xl font-semibold leading-tight tracking-[-0.045em] sm:mt-3 sm:text-[2.1rem]">Créez votre compte.</h1>
    <p class="mt-1 text-xs leading-5 text-slate-500 sm:mt-2 sm:text-sm sm:leading-6">Votre prochaine escapade commence ici.</p>

    <form method="POST" action="{{ route('register.store') }}" class="mt-4 space-y-3 sm:mt-5 sm:space-y-3">
        @csrf

        <div>
            <label for="name" class="mb-1 block text-[10px] font-semibold text-slate-700 sm:mb-1 sm:text-xs">Nom complet</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Camille Martin" required autofocus autocomplete="name"
                class="w-full rounded-xl border border-transparent bg-mist px-4 py-2.5 text-xs outline-none transition placeholder:text-slate-400 focus:border-slate-300 focus:bg-white focus:ring-4 focus:ring-black/5 sm:text-sm"
                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name')
                <p id="name-error" class="mt-1 flex items-start gap-2 text-[10px] leading-4 text-red-600 sm:text-xs"><span aria-hidden="true">!</span>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-1 block text-[10px] font-semibold text-slate-700 sm:mb-1 sm:text-xs">Adresse e-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="vous@exemple.fr" required autocomplete="email"
                class="w-full rounded-xl border border-transparent bg-mist px-4 py-2.5 text-xs outline-none transition placeholder:text-slate-400 focus:border-slate-300 focus:bg-white focus:ring-4 focus:ring-black/5 sm:text-sm"
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email')
                <p id="email-error" class="mt-1 flex items-start gap-2 text-[10px] leading-4 text-red-600 sm:text-xs"><span aria-hidden="true">!</span>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="mb-1 block text-[10px] font-semibold text-slate-700 sm:mb-1 sm:text-xs">Mot de passe</label>
            <input id="password" name="password" type="password" placeholder="8 caractères minimum" required autocomplete="new-password"
                class="w-full rounded-xl border border-transparent bg-mist px-4 py-2.5 text-xs outline-none transition placeholder:text-slate-400 focus:border-slate-300 focus:bg-white focus:ring-4 focus:ring-black/5 sm:text-sm"
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            @error('password')
                <p id="password-error" class="mt-1 flex items-start gap-2 text-[10px] leading-4 text-red-600 sm:text-xs"><span aria-hidden="true">!</span>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-[10px] font-semibold text-slate-700 sm:mb-1 sm:text-xs">Confirmer le mot de passe</label>
            <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Saisissez-le à nouveau" required autocomplete="new-password"
                class="w-full rounded-xl border border-transparent bg-mist px-4 py-2.5 text-xs outline-none transition placeholder:text-slate-400 focus:border-slate-300 focus:bg-white focus:ring-4 focus:ring-black/5 sm:text-sm">
        </div>

        <button type="submit" class="group flex w-full items-center justify-between rounded-full bg-ink px-5 py-2.5 text-xs font-semibold text-white shadow-lg shadow-black/10 transition hover:bg-[#303030] sm:py-3 sm:text-sm">
            Créer mon compte
            <span class="grid size-7 place-items-center rounded-full bg-white/15 transition group-hover:translate-x-0.5 sm:size-7" aria-hidden="true">→</span>
        </button>
    </form>

    <p class="mt-4 text-center text-[10px] text-slate-500 sm:mt-5 sm:text-xs">
        Déjà membre ?
        <a href="{{ route('login') }}" class="ml-1 font-semibold text-ink underline decoration-coral decoration-2 underline-offset-4">Se connecter</a>
    </p>
@endsection
