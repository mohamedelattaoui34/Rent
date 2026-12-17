<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminVehicleController extends Controller
{
    public function index(): View
    {
        $vehicles = Vehicle::query()->orderBy('name')->paginate(15);

        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create(): View
    {
        return view('admin.vehicles.create', ['vehicle' => new Vehicle]);
    }

    public function store(Request $request): RedirectResponse
    {
        $vehicle = Vehicle::create($this->validatedVehicle($request));

        return redirect()->route('admin.vehicles.index')->with('status', "{$vehicle->name} a été ajouté.");
    }

    public function edit(Vehicle $vehicle): View
    {
        return view('admin.vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $vehicle->update($this->validatedVehicle($request));

        return redirect()->route('admin.vehicles.index')->with('status', "{$vehicle->name} a été modifié.");
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        if ($vehicle->reservations()->exists()) {
            return back()->withErrors(['vehicle' => 'Cette voiture possède des réservations et ne peut pas être supprimée.']);
        }

        $vehicle->delete();

        return redirect()->route('admin.vehicles.index')->with('status', 'La voiture a été supprimée.');
    }

    private function validatedVehicle(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'price_per_day' => ['required', 'numeric', 'min:1', 'max:10000'],
            'seats' => ['required', 'integer', 'min:1', 'max:12'],
            'fuel' => ['required', 'string', 'max:50'],
            'transmission' => ['required', 'string', 'max:50'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $image = $validated['image'] ?? null;
        unset($validated['image']);

        if ($image instanceof UploadedFile) {
            $imagePath = $image->store('vehicles', 'public');

            if ($imagePath === false) {
                throw ValidationException::withMessages([
                    'image' => 'La photo n’a pas pu être enregistrée. Réessayez.',
                ]);
            }

            $validated['image_path'] = $imagePath;
        }

        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
