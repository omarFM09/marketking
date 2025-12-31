<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAsistenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
           Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->string('cliente_dni'); // Relación con el DNI de clientes
            $table->date('fecha');        // Solo fecha (sin hora)
            $table->timestamps();
            $table->unique(['cliente_dni', 'fecha']); 
            $table->index('cliente_dni'); // Acelera búsquedas por DNI
            $table->index('fecha');       // Acelera filtros por fecha
            $table->integer('user_id')->default(1);
        });
    }

    public function down()
    {
        Schema::dropIfExists('asistencias');
    }
}
