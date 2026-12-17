<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'users' => User::where('is_admin', false)->count(),
            'vehicles' => Vehicle::where('is_active', true)->count(),
            'reservations' => Reservation::count(),
            'pending' => Reservation::where('status', Reservation::STATUS_PENDING)->count(),
        ];

        $recentReservations = Reservation::with(['user', 'vehicle'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentReservations'));
    }
}
