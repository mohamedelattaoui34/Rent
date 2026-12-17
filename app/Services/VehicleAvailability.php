<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\Vehicle;

class VehicleAvailability
{
    public function isAvailable(
        Vehicle $vehicle,
        string $startDate,
        string $endDate,
        ?Reservation $except = null,
    ): bool {
        return ! Reservation::query()
            ->where('vehicle_id', $vehicle->id)
            ->where('status', Reservation::STATUS_ACCEPTED)
            ->whereDate('start_date', '<=', $endDate)
            ->whereDate('end_date', '>=', $startDate)
            ->when($except, fn ($query) => $query->where('id', '!=', $except->id))
            ->exists();
    }
}
