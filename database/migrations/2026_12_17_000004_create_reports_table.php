<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table): void {
            $table->id();
            $table->string('ticket_code', 30)->unique();
            $table->foreignId('region_id')
                ->nullable()
                ->constrained('regions')
                ->nullOnDelete();
            $table->foreignId('reporter_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->foreignId('assigned_to_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->enum('report_type', [
                'titik_api',
                'asap',
                'dugaan_pembakaran',
            ]);
            $table->enum('urgency_level', [
                'rendah',
                'sedang',
                'tinggi',
                'kritis',
            ])->default('sedang');
            $table->enum('priority_level', [
                'rendah',
                'sedang',
                'tinggi',
                'kritis',
            ])->default('sedang');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('location_accuracy_m', 10, 2)->nullable();
            $table->string('location_source', 30)->nullable();
            $table->text('address_note')->nullable();
            $table->dateTime('occurred_at');
            $table->dateTime('reported_at')->useCurrent();
            $table->enum('handling_status', [
                'baru',
                'diverifikasi',
                'ditugaskan',
                'dalam_penanganan',
                'terkendali',
                'selesai',
                'ditolak',
            ])->default('baru');
            $table->text('description')->nullable();

            // Data identitas bersifat opsional dan dapat dihapus sesuai kebijakan UU PDP.
            $table->boolean('is_anonymous')->default(true);
            $table->string('reporter_name', 150)->nullable();
            $table->string('reporter_email', 150)->nullable();
            $table->string('reporter_phone', 30)->nullable();
            $table->timestamp('identity_consent_at')->nullable();
            $table->string('privacy_notice_version', 30)->nullable();
            $table->timestamp('identity_expires_at')->nullable();

            $table->boolean('is_suspected_arson')->default(false);
            $table->text('arson_notes')->nullable();
            $table->timestamps();

            $table->index(['region_id', 'handling_status']);
            $table->index(['handling_status', 'priority_level']);
            $table->index(['report_type', 'urgency_level']);
            $table->index(['occurred_at', 'reported_at']);
            $table->index(['latitude', 'longitude']);
            $table->index('assigned_to_user_id');
            $table->index('is_suspected_arson');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};