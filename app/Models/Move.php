<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Move extends Model
{
    protected $fillable = ['name', 'category', 'power', 'accuracy'];

    protected $casts = [
        'power' => 'integer',
        'accuracy' => 'integer',
    ];

    public function pokemonSpecies()
    {
        return $this->hasMany(PokemonSpecies::class);
    }
}
