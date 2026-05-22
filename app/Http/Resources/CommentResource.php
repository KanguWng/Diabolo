<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'post_id' => $this->post_id,
            'content' => $this->content,
            'user' => [
                'id' => $this->user?->id,
                'username' => $this->user?->username,
                'profile_photo_url' => $this->user?->profile_photo
                    ? asset('storage/' . $this->user->profile_photo)
                    : asset('storage/default.jpg'),
            ],
            'created_at' => $this->created_at,
        ];
    }
}