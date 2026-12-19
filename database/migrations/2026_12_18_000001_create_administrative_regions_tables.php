<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regencies', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name', 150);
            $table->enum('type', ['kabupaten', 'kota']);
            $table->string('province', 100)->default('Jawa Timur');
            $table->timestamps();
            $table->index(['province', 'name']);
        });

        Schema::create('districts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('regency_id')->constrained('regencies')->cascadeOnDelete();
            $table->string('code', 10)->unique();
            $table->string('name', 150);
            $table->timestamps();
            $table->unique(['regency_id', 'name']);
        });

        Schema::create('villages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('district_id')->constrained('districts')->cascadeOnDelete();
            $table->string('code', 15)->unique();
            $table->string('name', 150);
            $table->enum('type', ['desa', 'kelurahan'])->default('desa');
            $table->timestamps();
            $table->unique(['district_id', 'name']);
        });

        Schema::table('reports', function (Blueprint $table): void {
            $table->foreignId('village_id')->nullable()->after('region_id')
                ->constrained('villages')->nullOnDelete();
            $table->index('village_id');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table): void {
            $table->dropForeign(['village_id']);
            $table->dropIndex(['village_id']);
            $table->dropColumn('village_id');
        });
        Schema::dropIfExists('villages');
        Schema::dropIfExists('districts');
        Schema::dropIfExists('regencies');
    }
};