<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('trainings', function (Blueprint $table) {
        $table->id();
        $table->dateTime('start_time');
        $table->string('type'); // Силовая, Тактика
        // Тренировку ведет один тренер
        $table->foreignId('coach_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });

    // Pivot table: player_training
    Schema::create('player_training', function (Blueprint $table) {
        $table->id();
        $table->foreignId('player_id')->constrained()->onDelete('cascade');
        $table->foreignId('training_id')->constrained()->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};
