<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Like;

class LikeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // user_id => [post_ids que le gustan]
        // Los usuarios no pueden darse like a sus propios posts
        $likes = [
            // Admin (1) da likes
            ['user_id' => 1, 'post_id' => 1],
            ['user_id' => 1, 'post_id' => 4],
            ['user_id' => 1, 'post_id' => 7],
            ['user_id' => 1, 'post_id' => 9],
            ['user_id' => 1, 'post_id' => 11],
 
            // Carlos (2) da likes
            ['user_id' => 2, 'post_id' => 1],
            ['user_id' => 2, 'post_id' => 2],
            ['user_id' => 2, 'post_id' => 4],
            ['user_id' => 2, 'post_id' => 8],
            ['user_id' => 2, 'post_id' => 9],
            ['user_id' => 2, 'post_id' => 10],
 
            // Laura (3) da likes (no puede dar a 1, 2, 3 que son suyos)
            ['user_id' => 3, 'post_id' => 4],
            ['user_id' => 3, 'post_id' => 5],
            ['user_id' => 3, 'post_id' => 7],
            ['user_id' => 3, 'post_id' => 9],
            ['user_id' => 3, 'post_id' => 10],
            ['user_id' => 3, 'post_id' => 11],
 
            // Miguel (4) da likes (no puede dar a 4, 5 que son suyos)
            ['user_id' => 4, 'post_id' => 1],
            ['user_id' => 4, 'post_id' => 2],
            ['user_id' => 4, 'post_id' => 7],
            ['user_id' => 4, 'post_id' => 8],
            ['user_id' => 4, 'post_id' => 9],
 
            // Innovatech (5) da likes
            ['user_id' => 5, 'post_id' => 1],
            ['user_id' => 5, 'post_id' => 6],
            ['user_id' => 5, 'post_id' => 9],
            ['user_id' => 5, 'post_id' => 10],
 
            // Sofía (6) da likes (no puede dar a 7, 8 que son suyos)
            ['user_id' => 6, 'post_id' => 1],
            ['user_id' => 6, 'post_id' => 2],
            ['user_id' => 6, 'post_id' => 4],
            ['user_id' => 6, 'post_id' => 5],
            ['user_id' => 6, 'post_id' => 6],
            ['user_id' => 6, 'post_id' => 11],
 
            // Diego (7) da likes (no puede dar a 9, 10 que son suyos)
            ['user_id' => 7, 'post_id' => 1],
            ['user_id' => 7, 'post_id' => 2],
            ['user_id' => 7, 'post_id' => 4],
            ['user_id' => 7, 'post_id' => 7],
            ['user_id' => 7, 'post_id' => 11],
 
            // TechForge (8) da likes
            ['user_id' => 8, 'post_id' => 1],
            ['user_id' => 8, 'post_id' => 6],
            ['user_id' => 8, 'post_id' => 9],
            ['user_id' => 8, 'post_id' => 10],
            ['user_id' => 8, 'post_id' => 11],
        ];
 
        foreach ($likes as $like) {
            Like::firstOrCreate($like);
        }
    }
}