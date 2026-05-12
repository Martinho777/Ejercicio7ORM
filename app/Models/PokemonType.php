<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PokemonType extends Model
{
    protected $fillable = ['name', 'color'];

    public function pokemonSpecies()
    {
        return $this->hasMany(PokemonSpecies::class);
    }
}
