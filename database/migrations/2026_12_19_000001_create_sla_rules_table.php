<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sla_rules', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->enum('priority_level', ['rendah', 'sedang', 'tinggi', 'kritis']);
            $table->unsignedInteger('response_time_minutes');
            $table->unsignedInteger('escalation_after_minutes')->nullable();
            $table->string('target_role_slug', 50)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['priority_level', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sla_rules');
    }
};