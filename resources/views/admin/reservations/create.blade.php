@extends('layouts.portal')

@section('title', 'Créer une réservation')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.reservations.index') }}" class="text-xs font-semibold text-slate-500 hover:text-ink">← Retour aux réservations</a>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-[9px] font-semibold uppercase tracking-[0.16em] text-coral">Après l’appel du client</p>
                <h1 class="mt-1 text-3xl font-semibold tracking-[-0.045em]">Créer une réservation</h1>
            </div>
            <a href="tel:0666421345" class="text-xs font-semibold text-slate-600 underline underline-offset-4">Agence · 06 66 42 13 45</a>
        </div>
        <p class="mt-2 text-sm leading-5 text-slate-500">Choisissez le client, le véhicule et les dates. La disponibilité est vérifiée avant toute acceptation.</p>

        <form method="POST" action="{{ route('admin.reservations.store') }}" class="mt-6 space-y-5 rounded-2xl border border-line bg-white p-5 sm:p-7" data-availability-form data-availability-url="{{ route('admin.reservations.availability') }}">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="user_id" class="mb-1.5 block text-xs font-semibold">Client</label>
                    <select id="user_id" name="user_id" required class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">
                        <option value="">Choisir un client</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected((string) old('user_id') === (string) $user->id)>{{ $user->name }} — {{ $user->email }}</option>
                        @endforeach
                    </select>
                    @error('user_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="vehicle_id" class="mb-1.5 block text-xs font-semibold">Voiture</label>
                    <select id="vehicle_id" name="vehicle_id" required data-availability-vehicle class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">
                        <option value="">Choisir une voiture</option>
                        @foreach ($vehicles as $vehicle)
                            <option value="{{ $vehicle->id }}" @selected((string) old('vehicle_id') === (string) $vehicle->id)>{{ $vehicle->name }} — {{ number_format((float) $vehicle->price_per_day, 0, ',', ' ') }} €/jour</option>
                        @endforeach
                    </select>
                    @error('vehicle_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="start_date" class="mb-1.5 block text-xs font-semibold">Date de départ</label>
                    <input id="start_date" name="start_date" type="date" required value="{{ old('start_date') }}" data-availability-start class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">
                    @error('start_date')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="end_date" class="mb-1.5 block text-xs font-semibold">Date de retour</label>
                    <input id="end_date" name="end_date" type="date" required value="{{ old('end_date') }}" data-availability-end class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">
                    @error('end_date')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-mist px-4 py-3">
                <p class="text-xs font-semibold">Disponibilité de la voiture</p>
                <p data-availability-message aria-live="polite" class="text-xs text-slate-500">Choisissez une voiture et une période.</p>
            </div>
            @error('availability')<p class="text-xs font-medium text-red-600">{{ $message }}</p>@enderror

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="status" class="mb-1.5 block text-xs font-semibold">Décision</label>
                    <select id="status" name="status" data-availability-status required class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">
                        <option value="{{ \App\Models\Reservation::STATUS_ACCEPTED }}" @selected(old('status', \App\Models\Reservation::STATUS_ACCEPTED) === \App\Models\Reservation::STATUS_ACCEPTED)>Accepter la réservation</option>
                        <option value="{{ \App\Models\Reservation::STATUS_REFUSED }}" @selected(old('status') === \App\Models\Reservation::STATUS_REFUSED)>Refuser la réservation</option>
                    </select>
                    @error('status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="admin_note" class="mb-1.5 block text-xs font-semibold">Note pour le client (facultatif)</label>
                    <input id="admin_note" name="admin_note" value="{{ old('admin_note') }}" maxlength="1000" placeholder="Précision sur la réservation" class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">
                    @error('admin_note')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <button type="submit" class="rounded-full bg-ink px-5 py-3 text-xs font-semibold text-white transition hover:opacity-85 disabled:cursor-not-allowed disabled:opacity-40">Enregistrer la décision</button>
        </form>
    </div>
@endsection
