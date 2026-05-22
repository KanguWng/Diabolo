<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobOffer extends Model
{
    protected $fillable = [
        'id',
        'user_id',
        'formation',
        'location',
        'title',
        'description',
        'abilities',
        'salary'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function inscriptions() {
        return $this->hasMany(OfferInscription::class, 'job_id');
    }

    
}
