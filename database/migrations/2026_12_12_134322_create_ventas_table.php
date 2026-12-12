<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')
                ->constrained()->restrictOnDelete();
            $table->foreignId('empleado_id')
                ->constrained()->restrictOnDelete();
            $table->dateTime('fecha_hora');
            $table->decimal('total', 10, 2)->default(0);
            $table->enum('estado', [
                'pendiente',
                'completada',
                'cancelada'
            ])->default('pendiente');
            $table->timestamps();

            $table->index(['empleado_id', 'fecha_hora']);
            $table->index(['cliente_id', 'fecha_hora']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
