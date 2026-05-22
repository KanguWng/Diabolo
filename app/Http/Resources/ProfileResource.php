<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
            'phone' => $this->phone,
            'description' => $this->description,
            'role' => $this->role,

            'profile_photo' => $this->profile_photo,
            'profile_photo_url' => $this->profile_photo
                ? asset('storage/' . $this->profile_photo)
                : asset('storage/default.jpg'),

            'banner' => $this->banner,
            'banner_url' => $this->banner
                ? asset('storage/' . $this->banner)
                : null,

            'abilities'        => $this->abilities,
            'formation'        => $this->formation,
            'experience'       => $this->experience,

            'posts' => $this->posts->map(function ($post) {
                return [
                    'id' => $post->id,
                    'title' => $post->title,
                    'description' => $post->description,
                    'created_at' => $post->created_at,
                    'images' => $post->images->map(function ($image) {
                        return [
                            'id' => $image->id,
                            'path' => $image->image,
                            'url' => $image->image
                                ? asset('storage/' . $image->image)
                                : null,
                        ];
                    }),
                    'comments_count' => $post->comments->count(),
                    'likes_count' => $post->likes->count(),
                ];
            }),

            'products' => $this->products->map(function ($product) {
                return [
                    'id' => $product->id,
                    'title' => $product->title,
                    'subtitle' => $product->subtitle,
                    'condition' => $product->condition,
                    'description' => $product->description,
                    'price' => $product->price,
                    'images' => $product->images->map(function ($image) {
                        return [
                            'id' => $image->id,
                            'path' => $image->image,
                            'url' => $image->image
                                ? asset('storage/' . $image->image)
                                : null,
                        ];
                    }),
                ];
            }),

            'job_offers' => $this->jobs->map(function ($job) {
                return [
                    'id' => $job->id,
                    'title' => $job->title,
                    'description' => $job->description,
                    'location' => $job->location,
                    'salary' => $job->salary,
                    'formation' => $job->formation,
                    'abilities' => $job->abilities,
                    'created_at' => $job->created_at,
                    'inscriptions_count' => $job->inscriptions->count(),
                ];
            }),
        ];
    }
}