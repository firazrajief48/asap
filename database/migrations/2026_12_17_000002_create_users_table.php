<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('role_id')
                ->constrained('roles')
                ->restrictOnDelete();
            $table->string('name', 150);
            $table->string('username', 100)->nullable()->unique();
            $table->string('email', 150)->unique();
            $table->string('password');
            $table->string('agency_name', 150)->nullable();
            $table->string('position', 100)->nullable();
            $table->string('phone', 30)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->index(['role_id', 'is_active']);
            $table->index('agency_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};