<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PokemonSpecies extends Model
{
    protected $table = 'pokemon_species';

    protected $fillable = [
        'region_id',
        'habitat_id',
        'pokemon_type_id',
        'ability_id',
        'move_id',
        'name',
        'pokedex_number',
        'base_hp',
        'base_attack',
        'base_defense',
        'base_speed',
        'height',
        'weight',
    ];

    protected $casts = [
        'pokedex_number' => 'integer',
        'base_hp' => 'integer',
        'base_attack' => 'integer',
        'base_defense' => 'integer',
        'base_speed' => 'integer',
        'height' => 'decimal:2',
        'weight' => 'decimal:2',
    ];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function habitat()
    {
        return $this->belongsTo(Habitat::class);
    }

    public function type()
    {
        return $this->belongsTo(PokemonType::class, 'pokemon_type_id');
    }

    public function ability()
    {
        return $this->belongsTo(Ability::class);
    }

    public function move()
    {
        return $this->belongsTo(Move::class);
    }

    public function instances()
    {
        return $this->hasMany(PokemonInstance::class);
    }
}
