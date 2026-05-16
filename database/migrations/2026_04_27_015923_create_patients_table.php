<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePatientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('patients', function (Blueprint $table) {
        $table->id();
        $table->string('numero_dossier')->unique();
        $table->string('nom');
        $table->string('prenom');
        $table->date('date_naissance');
        $table->string('telephone')->nullable();
        $table->string('contact_urgence')->nullable();
        $table->text('antecedents')->nullable();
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
        Schema::dropIfExists('patients');
    }
}
