<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habitat extends Model
{
    protected $fillable = ['name', 'climate'];

    public function pokemonSpecies()
    {
        return $this->hasMany(PokemonSpecies::class);
    }
}
