<?php

namespace App\Http\Controllers\Api\Profile;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Resources\ProfileResource;

class ProfileController extends Controller
{
    public function show($id)
    {
        $user = User::with([
            'abilities',
            'formations',
            'posts.images',
            'posts.comments',
            'posts.likes',
            'products.images',
            'jobs.inscriptions',
        ])->findOrFail($id);

        return new ProfileResource($user);
    }
}