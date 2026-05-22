<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Abilities;

class CircusAbilitiesSeeder extends Seeder
{
    public function run(): void
    {
        $usersAbilities = [
            10 => [
                'Fuego escénico',
                'Poi de fuego',
                'Staff de fuego',
                'Malabares de precisión',
                'Coreografía de movimiento',
                'Presencia escénica',
                'Animación de eventos',
                'Festivales',
            ],

            11 => [
                'Trapecio fijo',
                'Trapecio volante',
                'Telas aéreas',
                'Aro aéreo',
                'Creación escénica narrativa',
                'Expresión corporal',
                'Residencias artísticas',
                'Danza contemporánea',
            ],

            12 => [
                'Clown contemporáneo',
                'Improvisación con público',
                'Teatro físico',
                'Expresión corporal',
                'Creación de personajes',
                'Ritmo cómico',
                'Timing escénico',
                'Adaptación a espacios no convencionales',
            ],
        ];

        foreach ($usersAbilities as $userId => $abilityContents) {
            $user = User::find($userId);

            if (!$user) {
                continue;
            }

            $abilityIds = [];

            foreach ($abilityContents as $content) {
                $ability = Abilities::updateOrCreate(
                    ['content' => $content],
                    ['content' => $content]
                );

                $abilityIds[] = $ability->id;
            }

            $user->abilities()->syncWithoutDetaching($abilityIds);
        }
    }
}