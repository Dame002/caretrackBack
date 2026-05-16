<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConstantesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::create('constantes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('passage_id')->constrained()->onDelete('cascade');
        $table->string('tension')->nullable();
        $table->decimal('temperature', 4, 1)->nullable();
        $table->integer('saturation')->nullable();
        $table->integer('pouls')->nullable();
        $table->decimal('glycemie', 5, 2)->nullable();
        $table->datetime('date_mesure');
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
        Schema::dropIfExists('constantes');
    }
}
