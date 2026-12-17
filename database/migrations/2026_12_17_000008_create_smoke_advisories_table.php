<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('smoke_advisories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('region_id')->nullable()->constrained('regions')->nullOnDelete();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('advisory_type', [
                'keselamatan',
                'kesehatan',
                'layanan_pengungsian',
                'darurat',
            ]);
            $table->enum('severity_level', ['informasi', 'waspada', 'siaga', 'darurat'])->default('informasi');
            $table->string('title', 200);
            $table->text('message');
            $table->string('service_name', 150)->nullable();
            $table->text('service_address')->nullable();
            $table->string('service_phone', 30)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->dateTime('published_at')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->boolean('is_emergency')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['region_id', 'is_published', 'starts_at']);
            $table->index(['advisory_type', 'severity_level']);
            $table->index(['is_emergency', 'is_published']);
            $table->index(['latitude', 'longitude']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smoke_advisories');
    }
};