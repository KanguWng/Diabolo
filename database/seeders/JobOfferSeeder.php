<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JobOffer;

class JobOfferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $jobOffers = [

            // Director de circo (id=2)
            [
                'user_id'     => 2,
                'title'       => 'Acróbata junior para espectáculo aéreo',
                'description' => 'Buscamos acróbatas con energía y ganas de aprender. Formarás parte de números de trapecio, telas aéreas y espectáculos en altura dentro del circo itinerante.',
                'formation'   => 'Formación en artes circenses, danza o acrobacia deportiva',
                'abilities'   => 'Equilibrio, fuerza corporal, flexibilidad, trabajo en equipo, control del miedo',
                'salary'      => 1800.00,
                'location'    => 'Madrid',
            ],
            [
                'user_id'     => 2,
                'title'       => 'Malabarista profesional para gira internacional',
                'description' => 'Incorporamos malabarista para espectáculos diarios en distintas ciudades. Se valorará experiencia con fuego, cuchillos o manipulación avanzada de objetos.',
                'formation'   => 'Escuelas de circo o formación autodidacta demostrable',
                'abilities'   => 'Coordinación, precisión, ritmo escénico, manipulación de objetos',
                'salary'      => 2000.00,
                'location'    => 'Barcelona',
            ],

            // Innovatech (id=5)
            [
                'user_id'     => 5,
                'title'       => 'Técnico de iluminación para carpa principal',
                'description' => 'Responsable del diseño y control de luces durante los espectáculos. Crearás ambientes mágicos sincronizados con música y acrobacias.',
                'formation'   => 'Formación en sonido, iluminación o espectáculos en vivo',
                'abilities'   => 'Consolas DMX, iluminación LED, creatividad escénica, trabajo bajo presión',
                'salary'      => 2200.00,
                'location'    => 'Valencia',
            ],
            [
                'user_id'     => 5,
                'title'       => 'Encargado de logística del circo itinerante',
                'description' => 'Coordinación del montaje y desmontaje de la carpa en cada ciudad. Gestión de transporte, materiales y equipos del circo.',
                'formation'   => 'Experiencia en logística o gestión de eventos',
                'abilities'   => 'Organización, liderazgo, planificación, trabajo físico, gestión de equipos',
                'salary'      => 2500.00,
                'location'    => 'Sevilla',
            ],

            // TechForge (id=8)
            [
                'user_id'     => 8,
                'title'       => 'Director técnico de espectáculos circenses',
                'description' => 'Supervisión técnica de todos los efectos especiales del circo: fuego, luces, sonido y estructuras móviles durante el show.',
                'formation'   => 'Ingeniería técnica o experiencia en espectáculos en vivo',
                'abilities'   => 'Gestión técnica, seguridad en espectáculos, coordinación de equipos, resolución de problemas',
                'salary'      => 3200.00,
                'location'    => 'Bilbao',
            ],
            [
                'user_id'     => 8,
                'title'       => 'Especialista en efectos especiales para circo',
                'description' => 'Creación de efectos visuales y escénicos para números de magia, fuego y acrobacias. Trabajo creativo en espectáculos en vivo.',
                'formation'   => 'Artes escénicas, audiovisual o experiencia en espectáculos',
                'abilities'   => 'Creatividad, efectos visuales, manejo de materiales escénicos, innovación',
                'salary'      => 2800.00,
                'location'    => 'Granada',
            ],
            [
                'user_id'     => 8,
                'title'       => 'Diseñador de vestuario circense',
                'description' => 'Diseño y confección de vestuario para artistas del circo: payasos, acróbatas, magos y personajes fantásticos.',
                'formation'   => 'Diseño de moda, costura o artes escénicas',
                'abilities'   => 'Diseño textil, creatividad, costura, adaptación a espectáculos',
                'salary'      => 2100.00,
                'location'    => 'Málaga',
            ],
        ];

        foreach ($jobOffers as $offer) {
            JobOffer::firstOrCreate($offer);
        }
    }
}