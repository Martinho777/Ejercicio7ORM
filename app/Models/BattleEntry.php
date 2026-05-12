<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BattleEntry extends Model
{
    protected $fillable = [
        'battle_id',
        'pokemon_instance_id',
        'trainer_id',
        'damage_done',
        'fainted',
    ];

    protected $casts = [
        'damage_done' => 'integer',
        'fainted' => 'boolean',
    ];

    public function battle()
    {
        return $this->belongsTo(Battle::class);
    }

    public function pokemonInstance()
    {
        return $this->belongsTo(PokemonInstance::class);
    }

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }
}
