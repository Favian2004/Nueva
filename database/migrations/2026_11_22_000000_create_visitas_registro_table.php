<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitas_registro', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('huella', 32);       // id de la cookie sz_v
            $table->string('huella_ip', 64);    // hash de IP + navegador (para quien no acepta cookies)
            $table->timestamp('created_at')->nullable();

            $table->unique(['fecha', 'huella']);
            $table->index(['fecha', 'huella_ip']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitas_registro');
    }
};
