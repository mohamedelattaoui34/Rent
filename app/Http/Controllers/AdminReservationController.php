<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\VehicleAvailability;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminReservationController extends Controller
{
    public function index(): View
    {
        $reservations = Reservation::with(['user', 'vehicle'])->latest()->paginate(15);

        return view('admin.reservations.index', compact('reservations'));
    }

    public function create(): View
    {
        $users = User::where('is_admin', false)->orderBy('name')->get(['id', 'name', 'email']);
        $vehicles = Vehicle::where('is_active', true)->orderBy('name')->get();

        return view('admin.reservations.create', compact('users', 'vehicles'));
    }

    public function store(Request $request, VehicleAvailability $availability): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id,is_admin,0'],
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'status' => ['required', Rule::in([Reservation::STATUS_ACCEPTED, Reservation::STATUS_REFUSED])],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated, $availability) {
            $vehicle = Vehicle::query()->lockForUpdate()->findOrFail($validated['vehicle_id']);

            if ($validated['status'] === Reservation::STATUS_ACCEPTED) {
                $this->ensureAvailable(
                    $availability,
                    $vehicle,
                    $validated['start_date'],
                    $validated['end_date'],
                );
            }

            Reservation::create($validated);
        });

        return redirect()->route('admin.reservations.index')->with('status', 'La réservation a été créée.');
    }

    public function update(
        Request $request,
        Reservation $reservation,
        VehicleAvailability $availability,
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => ['required', Rule::in([Reservation::STATUS_ACCEPTED, Reservation::STATUS_REFUSED])],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($validated['status'] === Reservation::STATUS_ACCEPTED) {
            DB::transaction(function () use ($validated, $availability, $reservation) {
                $vehicle = Vehicle::query()->lockForUpdate()->findOrFail($reservation->vehicle_id);
                $reservation->refresh();

                $this->ensureAvailable(
                    $availability,
                    $vehicle,
                    $reservation->start_date->format('Y-m-d'),
                    $reservation->end_date->format('Y-m-d'),
                    $reservation,
                );

                $reservation->update($validated);
            });
        } else {
            $reservation->update($validated);
        }

        return back()->with('status', 'Le statut de la réservation a été mis à jour.');
    }

    public function availability(Request $request, VehicleAvailability $availability): JsonResponse
    {
        $validated = $request->validate([
            'vehicle_id' => ['required', 'exists:vehicles,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
        ]);

        $vehicle = Vehicle::findOrFail($validated['vehicle_id']);
        $isAvailable = $vehicle->is_active && $availability->isAvailable(
            $vehicle,
            $validated['start_date'],
            $validated['end_date'],
        );

        return response()->json([
            'available' => $isAvailable,
            'message' => $isAvailable
                ? 'Voiture disponible pour cette période.'
                : 'Voiture indisponible pour ces dates.',
        ]);
    }

    private function ensureAvailable(
        VehicleAvailability $availability,
        Vehicle $vehicle,
        string $startDate,
        string $endDate,
        ?Reservation $except = null,
    ): void {
        if (! $vehicle->is_active || ! $availability->isAvailable($vehicle, $startDate, $endDate, $except)) {
            throw ValidationException::withMessages([
                'availability' => 'Cette voiture n’est pas disponible pour la période choisie.',
            ]);
        }
    }
}
