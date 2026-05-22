<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Product extends Model
{
    protected $fillable = [
        'id',
        'user_id',
        'title',
        'subtitle',
        'condition',
        'image',
        'description',
        'price',
        'status',
    ];


    protected $casts = [
        'status' => 'boolean',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function images() {
        return $this->hasMany(ProductImage::class);
    }

}
