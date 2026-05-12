<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PokemonInstance extends Model
{
    protected $fillable = [
        'pokemon_species_id',
        'trainer_id',
        'nickname',
        'level',
        'is_shiny',
        'captured_at',
    ];

    protected $casts = [
        'level' => 'integer',
        'is_shiny' => 'boolean',
        'captured_at' => 'date',
    ];

    public function pokemonSpecies()
    {
        return $this->belongsTo(PokemonSpecies::class);
    }

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function battleEntries()
    {
        return $this->hasMany(BattleEntry::class);
    }
}
