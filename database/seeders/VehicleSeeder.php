<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        $vehicles = [
            [
                'name' => 'Fiat 500',
                'category' => 'Citadine',
                'description' => 'Compacte et pratique pour se déplacer en ville.',
                'image_path' => 'images/cars/fiat-500.jpg',
                'price_per_day' => 39,
                'seats' => 4,
                'fuel' => 'Essence',
                'transmission' => 'Automatique',
                'is_active' => true,
            ],
            [
                'name' => 'Audi A5',
                'category' => 'Élégante',
                'description' => 'Une berline confortable pour les longs trajets.',
                'image_path' => 'images/cars/audi-a5.jpg',
                'price_per_day' => 79,
                'seats' => 4,
                'fuel' => 'Essence',
                'transmission' => 'Automatique',
                'is_active' => true,
            ],
            [
                'name' => 'Ford Explorer',
                'category' => 'SUV familial',
                'description' => 'De la place pour toute la famille et les bagages.',
                'image_path' => 'images/cars/ford-explorer.jpg',
                'price_per_day' => 110,
                'seats' => 7,
                'fuel' => 'Hybride',
                'transmission' => 'Automatique',
                'is_active' => true,
            ],
        ];

        foreach ($vehicles as $vehicle) {
            Vehicle::updateOrCreate(['name' => $vehicle['name']], $vehicle);
        }
    }
}
