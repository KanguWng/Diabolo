<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'created_at' => $this->created_at,

            'user' => [
                'id' => $this->user?->id,
                'name' => $this->user?->name,
                'username' => $this->user?->username,
                'role' => $this->user?->role,
                'profile_photo' => $this->user?->profile_photo,
                'profile_photo_url' => $this->user?->profile_photo
                    ? asset('storage/' . $this->user->profile_photo)
                    : asset('storage/default.jpg'),
            ],

            'images' => $this->images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'path' => $image->image,
                    'url' => $image->image
                        ? asset('storage/' . $image->image)
                        : null,
                ];
            }),

            'comments' => $this->comments->map(function ($comment) {
                return [
                    'id' => $comment->id,
                    'content' => $comment->content,
                    'created_at' => $comment->created_at,
                    'user' => [
                        'id' => $comment->user?->id,
                        'username' => $comment->user?->username,
                        'profile_photo' => $comment->user?->profile_photo,
                        'profile_photo_url' => $comment->user?->profile_photo
                            ? asset('storage/' . $comment->user->profile_photo)
                            : asset('storage/default.jpg'),
                    ],
                ];
            }),

            'comments_count' => $this->comments->count(),
        ];
    }
}