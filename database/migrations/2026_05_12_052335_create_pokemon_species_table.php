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
        Schema::create('pokemon_species', function (Blueprint $table) {
    $table->id();
    $table->foreignId('region_id')->constrained()->cascadeOnDelete();
    $table->foreignId('habitat_id')->constrained()->cascadeOnDelete();
    $table->foreignId('pokemon_type_id')->constrained('pokemon_types')->cascadeOnDelete();
    $table->foreignId('ability_id')->constrained()->cascadeOnDelete();
    $table->foreignId('move_id')->constrained()->cascadeOnDelete();

    $table->string('name');
    $table->integer('pokedex_number');
    $table->integer('base_hp');
    $table->integer('base_attack');
    $table->integer('base_defense');
    $table->integer('base_speed');
    $table->decimal('height', 5, 2);
    $table->decimal('weight', 6, 2);

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pokemon_species');
    }
};
