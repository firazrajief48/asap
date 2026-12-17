<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_evidences', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('report_id')
                ->constrained('reports')
                ->cascadeOnDelete();
            $table->foreignId('uploaded_by_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('storage_disk', 50)->default('private');
            $table->string('file_path', 500);
            $table->string('original_filename', 255)->nullable();
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size_bytes');
            $table->char('sha256', 64)->nullable();
            $table->string('encryption_algorithm', 50)->default('application-managed');
            $table->string('encryption_key_reference', 255)->nullable();
            $table->string('encryption_iv', 255)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['report_id', 'created_at']);
            $table->index('uploaded_by_user_id');
            $table->index('sha256');
            $table->unique(['storage_disk', 'file_path']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_evidences');
    }
};