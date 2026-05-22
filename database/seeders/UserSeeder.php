<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = [
        [
            'name'          => 'Admin Principal',
            'username'      => 'admin',
            'email'         => 'admin@diabolo.com',
            'password'      => Hash::make('password'),
            'role'          => 'admin',
            'phone'         => '600000001',
            'description'   => 'Director del gran espectáculo Diabolo, responsable de coordinar artistas, funciones y logística del circo.',
            'profile_photo' => null,
        ],
        [
            'name'          => 'Carlos Martínez',
            'username'      => 'carlos_m',
            'email'         => 'carlos@diabolo.com',
            'password'      => Hash::make('password'),
            'role'          => 'business',
            'phone'         => '600000002',
            'description'   => 'Gestor de contrataciones y material técnico para espectáculos itinerantes de circo contemporáneo.',
            'profile_photo' => null,
        ],
        [
            'name'          => 'Laura Sánchez',
            'username'      => 'laura_s',
            'email'         => 'laura@diabolo.com',
            'password'      => Hash::make('password'),
            'role'          => 'worker',
            'phone'         => '600000003',
            'description'   => 'Artista de escenario especializada en coreografías aéreas y números de equilibrio en cuerda floja.',
            'profile_photo' => null,
        ],
        [
            'name'          => 'Miguel Torres',
            'username'      => 'miguel_t',
            'email'         => 'miguel@diabolo.com',
            'password'      => Hash::make('password'),
            'role'          => 'worker',
            'phone'         => '600000004',
            'description'   => 'Fotógrafo del circo encargado de capturar los momentos más intensos de acrobacias y espectáculos en vivo.',
            'profile_photo' => null,
        ],
        [
            'name'          => 'Innovatech S.L.',
            'username'      => 'innovatech',
            'email'         => 'contacto@innovatech.com',
            'password'      => Hash::make('password'),
            'role'          => 'business',
            'phone'         => '600000005',
            'description'   => 'Empresa encargada del diseño de sistemas de iluminación y sonido para grandes carpas de circo.',
            'profile_photo' => null,
        ],
        [
            'name'          => 'Sofía Ruiz',
            'username'      => 'sofia_r',
            'email'         => 'sofia@diabolo.com',
            'password'      => Hash::make('password'),
            'role'          => 'worker',
            'phone'         => '600000006',
            'description'   => 'Maquilladora y diseñadora de personajes circenses, experta en transformaciones de payasos y personajes fantásticos.',
            'profile_photo' => null,
        ],
        [
            'name'          => 'Diego López',
            'username'      => 'diego_l',
            'email'         => 'diego@diabolo.com',
            'password'      => Hash::make('password'),
            'role'          => 'worker',
            'phone'         => '600000007',
            'description'   => 'Técnico de backstage especializado en estructuras, seguridad y montaje de escenarios circenses.',
            'profile_photo' => null,
        ],
        [
            'name'          => 'TechForge Corp.',
            'username'      => 'techforge',
            'email'         => 'hr@techforge.com',
            'password'      => Hash::make('password'),
            'role'          => 'business',
            'phone'         => '600000008',
            'description'   => 'Compañía encargada del desarrollo tecnológico de espectáculos circenses modernos y experiencias inmersivas.',
            'profile_photo' => null,
        ],

       
    ];
 
        foreach ($users as $user) {
            User::firstOrCreate($user);
        }
    }
}
