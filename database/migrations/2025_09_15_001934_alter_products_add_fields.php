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
        Schema::table('products', function (Blueprint $table) {
            $table->string('sku', 50)->unique()->after('id');
            $table->string('nombre', 120)->after('sku');
            $table->string('descripcion_corta', 255)->nullable()->after('nombre');
            $table->text('descripcion_larga')->nullable()->after('descripcion_corta');
            $table->string('imagen_url', 2048)->nullable()->after('descripcion_larga');

            $table->unsignedInteger('precio_neto')->after('imagen_url');
            $table->unsignedInteger('precio_venta')->nullable()->after('precio_neto');

            $table->unsignedInteger('stock_actual')->after('precio_venta');
            $table->unsignedInteger('stock_minimo')->after('stock_actual');
            $table->unsignedInteger('stock_bajo')->after('stock_minimo');
            $table->unsignedInteger('stock_alto')->after('stock_bajo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'sku','nombre','descripcion_corta','descripcion_larga','imagen_url',
                'precio_neto','precio_venta',
                'stock_actual','stock_minimo','stock_bajo','stock_alto',
            ]);
        });
    }
};
