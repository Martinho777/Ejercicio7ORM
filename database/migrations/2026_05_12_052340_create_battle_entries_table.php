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
       Schema::create('battle_entries', function (Blueprint $table) {
    $table->id();
    $table->foreignId('battle_id')->constrained()->cascadeOnDelete();
    $table->foreignId('pokemon_instance_id')->constrained()->cascadeOnDelete();
    $table->foreignId('trainer_id')->constrained()->cascadeOnDelete();

    $table->integer('damage_done')->default(0);
    $table->boolean('fainted')->default(false);

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('battle_entries');
    }
};
