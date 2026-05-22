<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Formation;

class FormationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $formations = [

        [
            'user_id'     => 1,
            'title'       => 'Formación en artes circenses contemporáneas',
            'institution' => 'Escuela Nacional de Circo de Barcelona',
            'startDate'   => '2019-01-01',
            'endDate'     => '2019-12-31',
        ],
        [
            'user_id'     => 1,
            'title'       => 'Certificado en técnicas de acrobacia aérea',
            'institution' => 'Cirque Training Academy',
            'startDate'   => '2020-03-01',
            'endDate'     => '2020-06-30',
        ],

        // Carlos (user 2)
        [
            'user_id'     => 2,
            'title'       => 'Gestión de espectáculos y producción circense',
            'institution' => 'Instituto Europeo de Artes Escénicas',
            'startDate'   => '2018-09-01',
            'endDate'     => '2020-06-30',
        ],
        [
            'user_id'     => 2,
            'title'       => 'Logística de circos itinerantes y eventos en vivo',
            'institution' => 'Academia de Producción de Espectáculos',
            'startDate'   => '2021-01-15',
            'endDate'     => '2021-07-15',
        ],

        // Laura (user 3)
        [
            'user_id'     => 3,
            'title'       => 'Interpretación escénica y expresión corporal',
            'institution' => 'Escuela de Teatro y Circo de Lyon',
            'startDate'   => '2020-02-01',
            'endDate'     => '2020-12-31',
        ],
        [
            'user_id'     => 3,
            'title'       => 'Técnicas de equilibrio y cuerda floja',
            'institution' => 'Centro de Artes Aéreas Europeas',
            'startDate'   => '2021-03-01',
            'endDate'     => '2021-09-01',
        ],
    ];

        foreach ($formations as $f) {
            Formation::firstOrCreate($f);
        }
    }
}
