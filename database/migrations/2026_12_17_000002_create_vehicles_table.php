<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('category', 80);
            $table->text('description')->nullable();
            $table->text('image_path')->nullable();
            $table->decimal('price_per_day', 10, 2);
            $table->unsignedTinyInteger('seats');
            $table->string('fuel', 50);
            $table->string('transmission', 50);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
