<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string|null $image_path
 * @property bool $is_active
 */
#[Fillable([
    'name',
    'category',
    'description',
    'image_path',
    'price_per_day',
    'seats',
    'fuel',
    'transmission',
    'is_active',
])]
class Vehicle extends Model
{
    protected function casts(): array
    {
        return [
            'price_per_day' => 'decimal:2',
            'seats' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image_path) {
            return asset('images/cars/panamera-hero.jpg');
        }

        if (Str::startsWith($this->image_path, 'https://')) {
            return $this->image_path;
        }

        return Str::startsWith($this->image_path, 'vehicles/')
            ? asset('storage/'.$this->image_path)
            : asset($this->image_path);
    }
}
