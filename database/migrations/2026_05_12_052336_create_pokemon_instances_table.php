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
        Schema::create('pokemon_instances', function (Blueprint $table) {
    $table->id();
    $table->foreignId('pokemon_species_id')->constrained('pokemon_species')->cascadeOnDelete();
    $table->foreignId('trainer_id')->constrained()->cascadeOnDelete();

    $table->string('nickname')->nullable();
    $table->integer('level');
    $table->boolean('is_shiny')->default(false);
    $table->date('captured_at');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pokemon_instances');
    }
};
