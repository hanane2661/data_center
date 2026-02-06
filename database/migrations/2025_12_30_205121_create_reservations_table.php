<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id('id_reservation');
            $table->date('date_debut');
            $table->date('date_fin');
            $table->text('justification');
            $table->string('statut');

            // timestamps Laravel
            $table->timestamps();

            // Relation avec users
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Relation avec ressources
            $table->foreignId('ressource_id')
                  ->constrained('ressources', 'id_ressource')
                  ->cascadeOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reservations');
    }
};
