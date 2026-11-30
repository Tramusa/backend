<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('computer_service_orders', function (Blueprint $table) {
            $table->id();

            // Información del equipo
            $table->string('area');
            $table->string('equipment')->nullable();
            $table->string('equipment_model')->nullable();

            // Persona que utiliza el equipo (texto editable)
            $table->string('equipment_user')->nullable();

            // Conservamos las observaciones originales
            $table->longText('equipment_observations')->nullable();

            // 0 Pendiente autorización
            // 1 Autorizada
            // 2 En proceso
            // 3 Finalizada
            $table->unsignedTinyInteger('status')->default(0);

            // Usuario que autoriza
            $table->foreignId('authorized_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('authorized_at')->nullable();

            // Técnico asignado al mantenimiento
            $table->foreignId('responsible_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Usuario que inicia los trabajos
            $table->foreignId('started_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('started_at')->nullable();

            // Usuario que finaliza los trabajos
            $table->foreignId('finished_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('finished_at')->nullable();

            // Información del mantenimiento
            $table->text('summary')->nullable();
            $table->text('materials')->nullable();
            $table->text('observations')->nullable();

            // Usuario que registra la orden
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('computer_service_orders');
    }
};
