<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('id_notification');
            $table->string('titre');
            $table->text('message');
            $table->string('type');
            $table->boolean('lu')->default(false);

            // timestamps Laravel
            $table->timestamps();

            // Relation avec users
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notifications');
    }
};
