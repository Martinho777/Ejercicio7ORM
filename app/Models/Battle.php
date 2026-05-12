<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Battle extends Model
{
    protected $fillable = ['location', 'battle_date', 'winner_trainer_id'];

    protected $casts = [
        'battle_date' => 'date',
    ];

    public function winnerTrainer()
    {
        return $this->belongsTo(Trainer::class, 'winner_trainer_id');
    }

    public function entries()
    {
        return $this->hasMany(BattleEntry::class);
    }
}
