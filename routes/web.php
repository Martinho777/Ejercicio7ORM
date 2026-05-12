<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/consultas-pokemon', function () {
    $consulta1 = \App\Models\PokemonSpecies::with(['region', 'habitat', 'type'])
        ->whereHas('type', function ($query) {
            $query->where('name', 'Electric');
        })
        ->orderByDesc('base_speed')
        ->limit(10)
        ->get();

    $consulta2 = \App\Models\Trainer::withCount('pokemonInstances')
        ->where('badges', '>=', 3)
        ->orderByDesc('pokemon_instances_count')
        ->limit(10)
        ->get();

    // Se usa Eager Loading con with() para cargar pokemonSpecies, type y trainer desde el inicio.
    // Esto evita el problema N+1 porque no se hace una consulta adicional por cada registro.
    $consulta3 = \App\Models\PokemonInstance::with(['pokemonSpecies.type', 'trainer'])
        ->where('level', '>=', 70)
        ->orderByDesc('level')
        ->limit(10)
        ->get();

    $consulta4 = \App\Models\Battle::with(['winnerTrainer', 'entries.pokemonInstance.pokemonSpecies'])
        ->whereHas('entries', function ($query) {
            $query->where('damage_done', '>=', 150);
        })
        ->orderByDesc('battle_date')
        ->limit(5)
        ->get();

    $consulta5 = \App\Models\Move::where('category', 'physical')
        ->where('power', '>=', 80)
        ->orderByDesc('power')
        ->limit(10)
        ->get();

    return response()->json([
        'consulta_1_pokemon_electricos_ordenados_por_velocidad' => $consulta1,
        'consulta_2_entrenadores_con_mas_pokemon' => $consulta2,
        'consulta_3_eager_loading_ejemplares_nivel_alto' => $consulta3,
        'consulta_4_batallas_con_danio_alto' => $consulta4,
        'consulta_5_movimientos_fisicos_fuertes' => $consulta5,
    ]);
});
