<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    protected $fillable = ['name', 'age', 'hometown', 'badges'];

    protected $casts = [
        'age' => 'integer',
        'badges' => 'integer',
    ];

    public function pokemonInstances()
    {
        return $this->hasMany(PokemonInstance::class);
    }

    public function battleEntries()
    {
        return $this->hasMany(BattleEntry::class);
    }

    public function wonBattles()
    {
        return $this->hasMany(Battle::class, 'winner_trainer_id');
    }
}
