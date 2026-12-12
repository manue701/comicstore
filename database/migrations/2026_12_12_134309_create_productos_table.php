<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 150);
            $table->enum('tipo', [
                'manga',
                'comic_marvel',
                'comic_dc',
                'novela_grafica',
                'comic_independiente',
                'otro'
            ]);
            $table->string('autor', 100);
            $table->string('editorial', 80);
            $table->string('categoria', 60);
            $table->decimal('precio', 8, 2);
            $table->integer('stock')->default(0);
            $table->timestamps();
        });

        DB::statement(
            'ALTER TABLE productos
             ADD CONSTRAINT productos_precio_positivo_check
             CHECK (precio > 0)'
        );

        DB::statement(
            'ALTER TABLE productos
             ADD CONSTRAINT productos_stock_no_negativo_check
            CHECK (stock >= 0)'
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
