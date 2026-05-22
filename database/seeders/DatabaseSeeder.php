<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Seeder;
use Database\Seeders\FormationSeeder;
use Database\Seeders\PostSeeder;
use Database\Seeders\JobOfferSeeder;
use Database\Seeders\LikeSeeder;
use Database\Seeders\CommentSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\OfferInscriptionSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run() {

        $this->call([
            UserSeeder::class,           // 1. Usuarios (base de todo)
            PostSeeder::class,           // 2. Posts (dependen de users)
            LikeSeeder::class,           // 3. Likes (dependen de users + posts)
            CommentSeeder::class,        // 4. Comments (dependen de users + posts)
            ProductSeeder::class,        // 6. Productos (dependen de users)
            JobOfferSeeder::class,       // 8. Ofertas de trabajo (dependen de users)
            OfferInscriptionSeeder::class, // 9. Inscripciones (dependen de users + job_offers)
            CircusUsersSeeder::class,
        ]);
    }
}
