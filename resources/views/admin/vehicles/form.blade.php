<form method="POST" action="{{ $vehicle->exists ? route('admin.vehicles.update', $vehicle) : route('admin.vehicles.store') }}" enctype="multipart/form-data" class="mt-6 space-y-4 rounded-2xl border border-line bg-white p-5 sm:p-7">
    @csrf
    @if ($vehicle->exists)
        @method('PUT')
    @endif

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="name" class="mb-1.5 block text-xs font-semibold">Nom du véhicule</label>
            <input id="name" name="name" value="{{ old('name', $vehicle->name) }}" required maxlength="120" class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">
            @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="category" class="mb-1.5 block text-xs font-semibold">Catégorie</label>
            <input id="category" name="category" value="{{ old('category', $vehicle->category) }}" required maxlength="80" placeholder="Citadine, SUV…" class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">
            @error('category')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="price_per_day" class="mb-1.5 block text-xs font-semibold">Prix par jour (€)</label>
            <input id="price_per_day" name="price_per_day" type="number" min="1" max="10000" step="0.01" value="{{ old('price_per_day', $vehicle->price_per_day) }}" required class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">
            @error('price_per_day')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="seats" class="mb-1.5 block text-xs font-semibold">Nombre de places</label>
            <input id="seats" name="seats" type="number" min="1" max="12" value="{{ old('seats', $vehicle->seats) }}" required class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">
            @error('seats')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="fuel" class="mb-1.5 block text-xs font-semibold">Énergie</label>
            <input id="fuel" name="fuel" value="{{ old('fuel', $vehicle->fuel) }}" required maxlength="50" placeholder="Essence, hybride…" class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">
            @error('fuel')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="transmission" class="mb-1.5 block text-xs font-semibold">Transmission</label>
            <input id="transmission" name="transmission" value="{{ old('transmission', $vehicle->transmission) }}" required maxlength="50" placeholder="Automatique, manuelle…" class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">
            @error('transmission')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="description" class="mb-1.5 block text-xs font-semibold">Description</label>
        <textarea id="description" name="description" rows="3" maxlength="1000" class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-black/10">{{ old('description', $vehicle->description) }}</textarea>
        @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="image" class="mb-1.5 block text-xs font-semibold">Photo de la voiture</label>
        @if ($vehicle->exists && $vehicle->image_path)
            <div class="mb-3 flex items-center gap-3">
                <img src="{{ $vehicle->image_url }}" alt="Photo actuelle de {{ $vehicle->name }}" class="size-20 rounded-xl object-cover">
                <p class="text-[10px] text-slate-500">Photo actuelle. Choisissez un fichier uniquement pour la remplacer.</p>
            </div>
        @endif
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="w-full rounded-xl bg-mist px-4 py-3 text-sm outline-none file:mr-3 file:rounded-lg file:border-0 file:bg-white file:px-3 file:py-2 file:text-xs file:font-semibold focus:ring-2 focus:ring-black/10">
        <p class="mt-1 text-[10px] text-slate-400">Choisissez une image depuis votre ordinateur ou téléphone (JPG, PNG, WEBP, 5 Mo maximum).</p>
        @error('image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <input type="hidden" name="is_active" value="0">
    <label class="flex items-center gap-2 text-xs font-medium text-slate-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $vehicle->exists ? $vehicle->is_active : true)) class="size-4 rounded accent-black">
        Afficher cette voiture dans le catalogue client
    </label>

    <button class="rounded-full bg-ink px-5 py-3 text-xs font-semibold text-white transition hover:opacity-85">
        {{ $vehicle->exists ? 'Enregistrer les modifications' : 'Ajouter la voiture' }}
    </button>
</form>
