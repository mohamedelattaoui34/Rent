<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        if ($request->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $user = $request->user();
        $reservationCount = $user->reservations()->count();
        $acceptedReservationCount = $user->reservations()
            ->where('status', Reservation::STATUS_ACCEPTED)
            ->count();
        $vehicleCount = Vehicle::where('is_active', true)->count();

        return view('dashboard', compact('reservationCount', 'acceptedReservationCount', 'vehicleCount'));
    }

    public function reservations(Request $request): View|RedirectResponse
    {
        if ($request->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $reservations = $request->user()
            ->reservations()
            ->with('vehicle')
            ->latest()
            ->paginate(12);

        return view('customer.reservations', compact('reservations'));
    }

    public function catalog(Request $request): View|RedirectResponse
    {
        if ($request->user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:80'],
            'seats' => ['nullable', 'integer', 'min:1', 'max:12'],
            'max_price' => ['nullable', 'numeric', 'min:1', 'max:10000'],
        ]);

        $vehicles = Vehicle::query()
            ->where('is_active', true)
            ->when($filters['q'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category', $category))
            ->when($filters['seats'] ?? null, fn ($query, $seats) => $query->where('seats', '>=', $seats))
            ->when($filters['max_price'] ?? null, fn ($query, $price) => $query->where('price_per_day', '<=', $price))
            ->orderBy('price_per_day')
            ->get();

        $categories = Vehicle::query()
            ->where('is_active', true)
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('customer.catalog', compact('vehicles', 'categories', 'filters'));
    }
}
