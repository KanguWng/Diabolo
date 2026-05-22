<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OfferInscription extends Model
{
    protected $fillable = [
        'user_id',
        'job_id',
        'state',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function offer() {
        return $this->belongsTo(JobOffer::class, 'job_id');
    }
}
