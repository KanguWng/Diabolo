<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ProductResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'condition' => $this->condition,
            'description' => $this->description,
            'price' => $this->price,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'user' => [
                'id' => $this->user?->id,
                'username' => $this->user?->username,
                'name' => $this->user?->name,
                'profile_photo' => $this->user?->profile_photo,
                'profile_photo_url' => $this->user?->profile_photo
                    ? asset('storage/' . $this->user->profile_photo)
                    : asset('storage/default.jpg'),
            ],
            'images' => $this->images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'path' => $image->image,
                    'url' => $image->image ? asset('storage/' . $image->image) : null,
                ];
            }),
        ];
    }
}
