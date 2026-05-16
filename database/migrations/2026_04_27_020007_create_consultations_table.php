<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConsultationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::create('consultations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('passage_id')->constrained()->onDelete('cascade');
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->text('examen_clinique')->nullable();
        $table->text('diagnostic')->nullable();
        $table->text('prescription')->nullable();
        $table->enum('decision_sortie', [
            'retour_domicile',
            'hospitalisation',
            'transfert'
        ])->nullable();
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
        Schema::dropIfExists('consultations');
    }
}
