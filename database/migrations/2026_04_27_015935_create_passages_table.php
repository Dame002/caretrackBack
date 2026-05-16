<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePassagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::create('passages', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained()->onDelete('cascade');
        $table->datetime('date_arrivee');
        $table->enum('statut', [
            'en_attente_triage',
            'en_attente_medecin', 
            'en_consultation',
            'en_soins',
            'sorti'
        ])->default('en_attente_triage');
        $table->enum('triage_couleur', [
            'rouge',
            'orange', 
            'jaune',
            'vert'
        ])->nullable();
        $table->datetime('date_sortie')->nullable();
        $table->string('motif_sortie')->nullable();
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('passages');
    }
}
