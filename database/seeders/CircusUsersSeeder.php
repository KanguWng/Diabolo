<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CircusUsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Aina Torres',
                'username' => 'aina.fireflow',
                'email' => 'aina.torres.fireflow@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'worker',
                'description' => 'Artista de fuego de Valencia. Trabajo con poi, staff y malabares, combinando precisión, ritmo y energía escénica en directo.',
            ],
            [
                'name' => 'Clara Vega',
                'username' => 'clara.aerial',
                'email' => 'clara.vega.aerial@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'worker',
                'description' => 'Artista aérea de Barcelona. Exploro trapecio, telas y aro desde la técnica, la emoción y el movimiento escénico.',
            ],
            [
                'name' => 'Leo Vargas',
                'username' => 'leo.clownflow',
                'email' => 'leo.vargas.clownflow@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'worker',
                'description' => 'Clown contemporáneo de Sevilla. Trabajo con humor físico, improvisación, público y creación de personajes para calle y escena.',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}