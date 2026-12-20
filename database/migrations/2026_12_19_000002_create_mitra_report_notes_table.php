<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mitra_report_notes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('agency_name', 150);
            $table->text('note');
            $table->timestamps();
            $table->index(['report_id', 'agency_name']);
        });
    }

    public function down(): void { Schema::dropIfExists('mitra_report_notes'); }
};