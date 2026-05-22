<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'id',
        'name',
        'username',
        'email',
        'formation',
        'abilities',
        'experience',
        'phone',
        'password',
        'description',
        'profile_photo',
        'banner',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified' => 'datetime',
    ];

    public function formations()
    {
        return $this->hasMany(Formation::class);
    }

    public function jobs()
    {
        return $this->hasMany(JobOffer::class);
    }

    public function inscriptions()
    {
        return $this->hasMany(OfferInscription::class);
    }

    public function abilities()
    {
        return $this->belongsToMany(Abilities::class, 'user_abilities', 'user_id', 'ability_id');
    }

    public function jobOffers()
    {
        return $this->belongsToMany(
            JobOffer::class,
            'offer_inscriptions',
            'user_id',
            'job_offer_id'
        );
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}