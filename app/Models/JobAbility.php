<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobAbility extends Model
{
    protected $fillable = [
        'offer_id',
        'ability_id',
    ];

    public function offer() {
        return $this->hasMany(JobOffer::class, 'offer_id');
    }

    public function ability() {
        return $this->hasMany(Abilities::class, 'ability_id');
    }
}
