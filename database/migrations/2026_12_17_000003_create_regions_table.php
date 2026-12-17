<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regions', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 50);
            $table->string('name', 150);
            $table->string('province', 100)->default('Jawa Timur');
            $table->enum('region_type', [
                'gunung',
                'taman_nasional',
                'kawasan_hutan',
                'wilayah_administratif',
            ])->default('kawasan_hutan');
            $table->string('regency_city', 100)->nullable();
            $table->text('description')->nullable();
            $table->decimal('reference_latitude', 10, 7)->nullable();
            $table->decimal('reference_longitude', 10, 7)->nullable();
            $table->decimal('min_latitude', 10, 7)->nullable();
            $table->decimal('max_latitude', 10, 7)->nullable();
            $table->decimal('min_longitude', 10, 7)->nullable();
            $table->decimal('max_longitude', 10, 7)->nullable();
            $table->unsignedInteger('elevation_m')->nullable();
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('code');
            $table->index(['province', 'region_type']);
            $table->index(['reference_latitude', 'reference_longitude']);
            $table->index(['is_active', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regions');
    }
};