<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Formation;

class CircusFormationsSeeder extends Seeder
{
    public function run(): void
    {
        $formations = [
            // Aina Torres - id 10
            [
                'user_id' => 10,
                'title' => 'Artes escénicas y performance contemporáneo',
                'institution' => 'Escuela de Artes Escénicas de Valencia',
                'startDate' => '2009-09-01',
                'endDate' => '2012-06-30',
            ],
            [
                'user_id' => 10,
                'title' => 'Especialización en manipulación de fuego',
                'institution' => 'Fire Flow Academy',
                'startDate' => '2013-01-15',
                'endDate' => '2014-07-15',
            ],
            [
                'user_id' => 10,
                'title' => 'Malabares técnicos y ritmo escénico',
                'institution' => 'Centro de Circo Mediterráneo',
                'startDate' => '2015-02-01',
                'endDate' => '2015-11-30',
            ],

            // Clara Vega - id 11
            [
                'user_id' => 11,
                'title' => 'Circo contemporáneo',
                'institution' => 'Ateneu Popular 9 Barris',
                'startDate' => '2018-09-01',
                'endDate' => '2020-06-30',
            ],
            [
                'user_id' => 11,
                'title' => 'Danza y movimiento escénico',
                'institution' => 'Institut del Teatre de Barcelona',
                'startDate' => '2020-09-01',
                'endDate' => '2021-06-30',
            ],
            [
                'user_id' => 11,
                'title' => 'Especialización en disciplinas aéreas',
                'institution' => 'Escola Rogelio Rivel',
                'startDate' => '2021-09-01',
                'endDate' => '2022-07-15',
            ],

            // Leo Vargas - id 12
            [
                'user_id' => 12,
                'title' => 'Formación en clown y teatro físico',
                'institution' => 'Escuela de Teatro Físico de Sevilla',
                'startDate' => '2017-09-01',
                'endDate' => '2019-06-30',
            ],
            [
                'user_id' => 12,
                'title' => 'Talleres de improvisación escénica',
                'institution' => 'Laboratorio de Improvisación Escénica',
                'startDate' => '2019-10-01',
                'endDate' => '2020-03-30',
            ],
            [
                'user_id' => 12,
                'title' => 'Formación en circo contemporáneo',
                'institution' => 'Centro Andaluz de Circo',
                'startDate' => '2020-09-01',
                'endDate' => '2021-07-15',
            ],
        ];

        foreach ($formations as $formation) {
            Formation::updateOrCreate(
                [
                    'user_id' => $formation['user_id'],
                    'title' => $formation['title'],
                    'institution' => $formation['institution'],
                ],
                $formation
            );
        }
    }
}