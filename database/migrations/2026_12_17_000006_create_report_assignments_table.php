<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $table->foreignId('assigned_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('agency_name', 150);
            $table->string('unit_name', 150)->nullable();
            $table->string('contact_phone', 30)->nullable();
            $table->enum('assignment_status', [
                'ditugaskan',
                'diterima',
                'dalam_perjalanan',
                'di_lokasi',
                'selesai',
                'dibatalkan',
            ])->default('ditugaskan');
            $table->text('assignment_note')->nullable();
            $table->dateTime('assigned_at')->useCurrent();
            $table->dateTime('accepted_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();

            $table->index(['report_id', 'assignment_status']);
            $table->index(['agency_name', 'assignment_status']);
            $table->index('assigned_to_user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_assignments');
    }
};