<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $posts = [
        [
            'user_id'     => 3,
            'title'       => 'Primer ensayo con números de cuerda floja',
            'image'       => 'posts/post1.jpg',
            'description' => 'Después de semanas de entrenamiento, logré completar mi primera coreografía en cuerda floja sin perder el equilibrio. Un paso más en mi carrera circense.',
        ],
        [
            'user_id'     => 3,
            'title'       => 'Consejos para actuar bajo la carpa principal',
            'image'       => 'posts/post2.jpg',
            'description' => 'Comparto técnicas para mantener la concentración en espectáculos en vivo, controlar los nervios y conectar con el público del circo.',
        ],
        [
            'user_id'     => 3,
            'title'       => 'La vida entre giras de un circo itinerante',
            'image'       => null,
            'description' => 'Llevo años viajando de ciudad en ciudad con el circo y quiero compartir cómo es vivir constantemente montando y desmontando la carpa.',
        ],

        [
            'user_id'     => 4,
            'title'       => 'Sesión fotográfica durante el espectáculo nocturno',
            'image'       => 'posts/post4.jpg',
            'description' => 'Capturé los mejores momentos del show nocturno bajo las luces de la carpa. La combinación de fuego, acrobacias y público fue espectacular.',
        ],
        [
            'user_id'     => 4,
            'title'       => 'Nuevo equipo para capturar acrobacias aéreas',
            'image'       => 'posts/post5.jpg',
            'description' => 'Estrené una nueva cámara para fotografiar números aéreos en movimiento. La velocidad y precisión son clave en este tipo de espectáculos.',
        ],

        [
            'user_id'     => 2,
            'title'       => 'Buscamos artistas para nueva temporada de circo',
            'image'       => null,
            'description' => 'Estamos ampliando nuestro elenco circense y buscamos acróbatas, malabaristas y artistas de fuego para la próxima gira internacional.',
        ],

        [
            'user_id'     => 6,
            'title'       => 'Rediseño de maquillaje para personajes de circo',
            'image'       => 'posts/post7.jpg',
            'description' => 'He trabajado en un nuevo diseño de maquillaje para personajes circenses, combinando estilos clásicos de payaso con estética moderna.',
        ],
        [
            'user_id'     => 6,
            'title'       => 'Herramientas creativas para espectáculos visuales',
            'image'       => 'posts/post8.jpg',
            'description' => 'Uso técnicas de iluminación, pintura facial y diseño escénico para crear personajes únicos que conecten con el público del circo.',
        ],

        [
            'user_id'     => 7,
            'title'       => 'Optimización del montaje de estructuras circenses',
            'image'       => null,
            'description' => 'Hemos reducido el tiempo de montaje de la carpa principal gracias a una mejor organización de equipos y herramientas de trabajo en altura.',
        ],
        [
            'user_id'     => 7,
            'title'       => 'Por qué usamos sistemas modulares en el circo',
            'image'       => 'posts/post10.jpg',
            'description' => 'Los sistemas modulares nos permiten montar y desmontar escenarios de forma rápida durante las giras sin comprometer la seguridad.',
        ],

        [
            'user_id'     => 5,
            'title'       => 'Caso de éxito: automatización de iluminación en espectáculos de circo',
            'image'       => 'posts/post11.jpg',
            'description' => 'Implementamos un sistema inteligente de luces sincronizadas con música y acrobacias, mejorando la experiencia del público en un 100%.',
        ],
    ];
 
        foreach ($posts as $post) {
            Post::firstOrCreate($post);
        }
    }
}
