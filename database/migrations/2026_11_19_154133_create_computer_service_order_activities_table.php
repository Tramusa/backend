<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('computer_service_order_activities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_order_id')
                ->constrained('computer_service_orders')
                ->cascadeOnDelete();

            $table->foreignId('concentrate_id')
                ->constrained('maintenance_general_concentrates')
                ->restrictOnDelete();

            // Copia de la descripción del concentrado
            $table->text('description');

            // Copia de las observaciones del concentrado
            $table->longText('observations')->nullable();

            // Permite marcar cada actividad como atendida
            $table->boolean('completed')->default(false);

            $table->timestamps();

            // Una actividad solo puede pertenecer a una orden
            $table->unique('concentrate_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('computer_service_order_activities');
    }
};
