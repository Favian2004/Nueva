<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Las imágenes que el admin sube directo también pueden tener vigencia: nombre del negocio,
    // cuánto cobró (opcional) y fechas de inicio / vencimiento. Sin fecha de vencimiento = no vence.
    public function up(): void
    {
        Schema::table('anuncio_imagenes', function (Blueprint $table) {
            $table->string('nombre_negocio', 150)->nullable();
            $table->decimal('monto', 10, 2)->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_vencimiento')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('anuncio_imagenes', function (Blueprint $table) {
            $table->dropColumn(['nombre_negocio', 'monto', 'fecha_inicio', 'fecha_vencimiento']);
        });
    }
};
