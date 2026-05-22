<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAbility extends Model
{
    protected $fillable = [
        'user_id',
        'ability_id',
    ];

    public function user() {
        return $this->hasMany(User::class);
    }

    public function ability() {
        return $this->hasMany(Abilities::class, 'ability_id');
    }
}
