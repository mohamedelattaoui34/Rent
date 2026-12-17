<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $vehicles = Vehicle::query()
            ->where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('vehicles'));
    }
}
