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
        Schema::create('products', function (Blueprint $t) {
        $t->id();
        $t->string('sku')->unique();
        $t->string('nombre');
        $t->string('descripcion_corta');
        $t->text('descripcion_larga');
        $t->string('imagen_url');
        $t->integer('precio_neto');
        $t->integer('precio_venta');
        $t->integer('stock_actual');
        $t->integer('stock_minimo');
        $t->integer('stock_bajo');
        $t->integer('stock_alto');
        $t->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
