<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Ajoute la colonne si elle n'existe pas encore
            if (!Schema::hasColumn('users', 'service_id')) {
                $table->unsignedBigInteger('service_id')->nullable()->after('role');
            }

            // Ajoute la FK
            $table->foreign('service_id')
                  ->references('id')
                  ->on('services')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn('service_id');
        });
    }
};
