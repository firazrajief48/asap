<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('escalation_rules', function (Blueprint $table): void {
            $table->id();
            $table->enum('priority_level', ['rendah', 'sedang', 'tinggi', 'kritis']);
            $table->unsignedInteger('response_time_minutes');
            $table->string('target_agency_name', 150)->nullable();
            $table->string('target_role_slug', 50)->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['priority_level', 'target_agency_name']);
            $table->index(['is_active', 'priority_level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('escalation_rules');
    }
};