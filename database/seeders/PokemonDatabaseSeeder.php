<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PokemonDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('regions')->insert([
            ['name' => 'Kanto', 'description' => 'Region clasica', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Johto', 'description' => 'Region natural', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Hoenn', 'description' => 'Region acuatica', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sinnoh', 'description' => 'Region montanosa', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Unova', 'description' => 'Region moderna', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('habitats')->insert([
            ['name' => 'Bosque', 'climate' => 'Humedo', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Montana', 'climate' => 'Frio', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Playa', 'climate' => 'Calido', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Cueva', 'climate' => 'Oscuro', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Ciudad', 'climate' => 'Templado', 'created_at' => $now, 'updated_at' => $now],
        ]);

        DB::table('pokemon_types')->insert([
            ['name' => 'Fire', 'color' => 'Red', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Water', 'color' => 'Blue', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Grass', 'color' => 'Green', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Electric', 'color' => 'Yellow', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Rock', 'color' => 'Brown', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Psychic', 'color' => 'Purple', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $abilities = [];
        for ($i = 1; $i <= 100; $i++) {
            $abilities[] = [
                'name' => 'Ability '.$i,
                'description' => 'Habilidad especial numero '.$i,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('abilities')->insert($abilities);

        $moves = [];
        $categories = ['physical', 'special', 'status'];
        for ($i = 1; $i <= 150; $i++) {
            $moves[] = [
                'name' => 'Move '.$i,
                'category' => $categories[array_rand($categories)],
                'power' => random_int(20, 120),
                'accuracy' => random_int(60, 100),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('moves')->insert($moves);

        $trainers = [];
        for ($i = 1; $i <= 1200; $i++) {
            $trainers[] = [
                'name' => 'Trainer '.$i,
                'age' => random_int(10, 45),
                'hometown' => 'Town '.$i,
                'badges' => random_int(0, 8),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        foreach (array_chunk($trainers, 500) as $chunk) {
            DB::table('trainers')->insert($chunk);
        }

        $species = [];
        for ($i = 1; $i <= 700; $i++) {
            $species[] = [
                'region_id' => random_int(1, 5),
                'habitat_id' => random_int(1, 5),
                'pokemon_type_id' => random_int(1, 6),
                'ability_id' => random_int(1, 100),
                'move_id' => random_int(1, 150),
                'name' => 'Pokemon '.$i,
                'pokedex_number' => $i,
                'base_hp' => random_int(30, 150),
                'base_attack' => random_int(30, 150),
                'base_defense' => random_int(30, 150),
                'base_speed' => random_int(20, 150),
                'height' => random_int(3, 30) / 10,
                'weight' => random_int(20, 900) / 10,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        foreach (array_chunk($species, 500) as $chunk) {
            DB::table('pokemon_species')->insert($chunk);
        }

        $instances = [];
        for ($i = 1; $i <= 7500; $i++) {
            $instances[] = [
                'pokemon_species_id' => random_int(1, 700),
                'trainer_id' => random_int(1, 1200),
                'nickname' => 'Poke '.$i,
                'level' => random_int(1, 100),
                'is_shiny' => random_int(1, 100) <= 5,
                'captured_at' => Carbon::now()->subDays(random_int(1, 900))->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        foreach (array_chunk($instances, 500) as $chunk) {
            DB::table('pokemon_instances')->insert($chunk);
        }

        $battles = [];
        for ($i = 1; $i <= 1200; $i++) {
            $battles[] = [
                'location' => 'Arena '.$i,
                'battle_date' => Carbon::now()->subDays(random_int(1, 365))->toDateString(),
                'winner_trainer_id' => random_int(1, 1200),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        foreach (array_chunk($battles, 500) as $chunk) {
            DB::table('battles')->insert($chunk);
        }

        $entries = [];
        for ($i = 1; $i <= 3000; $i++) {
            $entries[] = [
                'battle_id' => random_int(1, 1200),
                'pokemon_instance_id' => random_int(1, 7500),
                'trainer_id' => random_int(1, 1200),
                'damage_done' => random_int(0, 300),
                'fainted' => random_int(1, 100) <= 40,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        foreach (array_chunk($entries, 500) as $chunk) {
            DB::table('battle_entries')->insert($chunk);
        }
    }
}
