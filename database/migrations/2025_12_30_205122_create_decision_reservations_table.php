<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('decision_reservations', function (Blueprint $table) {
            $table->id('id_decision');
            $table->string('decision');
            $table->text('commentaire')->nullable();
            $table->date('date_decision');

            // Relation avec reservations
            $table->foreignId('reservation_id')
                  ->constrained('reservations', 'id_reservation')
                  ->cascadeOnDelete();

            // Relation avec users
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('decision_reservations');
    }
};
