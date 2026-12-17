<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('escalations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $table->foreignId('escalation_rule_id')->constrained('escalation_rules')->restrictOnDelete();
            $table->foreignId('escalated_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('target_agency_name', 150)->nullable();
            $table->string('target_role_slug', 50)->nullable();
            $table->enum('status', ['terpicu', 'dikirim', 'diterima', 'ditangani', 'selesai'])->default('terpicu');
            $table->dateTime('due_at');
            $table->dateTime('triggered_at')->useCurrent();
            $table->dateTime('acknowledged_at')->nullable();
            $table->dateTime('resolved_at')->nullable();
            $table->text('reason')->nullable();
            $table->text('resolution_note')->nullable();
            $table->timestamps();

            $table->index(['report_id', 'status']);
            $table->index(['status', 'due_at']);
            $table->index(['target_agency_name', 'status']);
            $table->unique(['report_id', 'escalation_rule_id', 'triggered_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('escalations');
    }
};