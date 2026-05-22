<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Comment;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $comments = [

        // Post 1 - cuerda floja
        ['user_id' => 2, 'post_id' => 1, 'content' => '¡Increíble trabajo en la cuerda floja! La precisión que tienes es digna del espectáculo principal.'],
        ['user_id' => 4, 'post_id' => 1, 'content' => '¿Cuánto tiempo tardaste en dominar el equilibrio sin red de seguridad?'],
        ['user_id' => 7, 'post_id' => 1, 'content' => 'La técnica de respiración es clave en números de altura. Muy buen trabajo.'],
        ['user_id' => 3, 'post_id' => 1, 'content' => '@diego_l Practico respiración controlada y concentración visual fija. ¡Gracias por los consejos!'],

        // Post 2 - técnicas de actuación
        ['user_id' => 6, 'post_id' => 2, 'content' => 'Los consejos para escena bajo la carpa son oro puro. Especialmente el control del público.'],
        ['user_id' => 7, 'post_id' => 2, 'content' => 'Yo siempre practico antes del show para sincronizar música y movimiento.'],

        // Post 3 - vida circense
        ['user_id' => 4, 'post_id' => 3, 'content' => 'La vida viajando con el circo es dura pero mágica. Cada ciudad tiene su propio público.'],
        ['user_id' => 1, 'post_id' => 3, 'content' => 'Lo más difícil es no tener un lugar fijo, pero el escenario lo compensa todo.'],

        // Post 4 - espectáculo nocturno
        ['user_id' => 3, 'post_id' => 4, 'content' => 'Las luces del espectáculo nocturno hacen que cada salto parezca magia real.'],
        ['user_id' => 6, 'post_id' => 4, 'content' => 'Ese contraste entre fuego y oscuridad es espectacular. ¿Usaste iluminación cálida?'],
        ['user_id' => 4, 'post_id' => 4, 'content' => '@sofia_r Sí, combinamos LED cálido con fuego controlado para el efecto.'],

        // Post 5 - nuevo equipo
        ['user_id' => 1, 'post_id' => 5, 'content' => 'Las cámaras modernas capturan incluso el movimiento más rápido de los acróbatas.'],
        ['user_id' => 3, 'post_id' => 5, 'content' => 'Qué difícil debe ser fotografiar números en movimiento constante.'],

        // Post 6 - nuevos artistas
        ['user_id' => 3, 'post_id' => 6, 'content' => '¡Me encantaría unirme a la gira! Soy especialista en equilibrio y fuego.'],
        ['user_id' => 7, 'post_id' => 6, 'content' => 'El circo siempre necesita sangre nueva con pasión por el escenario.'],
        ['user_id' => 2, 'post_id' => 6, 'content' => '@diego_l Buscamos disciplina, creatividad y resistencia física.'],

        // Post 7 - maquillaje circense
        ['user_id' => 4, 'post_id' => 7, 'content' => 'El maquillaje define completamente el personaje en escena. Excelente trabajo.'],
        ['user_id' => 3, 'post_id' => 7, 'content' => 'Los colores y formas ayudan a transmitir emoción al público sin palabras.'],
        ['user_id' => 1, 'post_id' => 7, 'content' => 'El vestuario y maquillaje son parte esencial del espectáculo.'],

        // Post 8 - herramientas creativas
        ['user_id' => 3, 'post_id' => 8, 'content' => 'La iluminación es clave para crear atmósferas mágicas en el circo.'],
        ['user_id' => 6, 'post_id' => 8, 'content' => '@laura_s Totalmente, sin luz no hay emoción en escena.'],

        // Post 9 - logística circense
        ['user_id' => 7, 'post_id' => 9, 'content' => 'Montar la carpa en menos tiempo mejora muchísimo la eficiencia del circo itinerante.'],
        ['user_id' => 3, 'post_id' => 9, 'content' => 'El trabajo en equipo es lo que hace posible cada espectáculo.'],
        ['user_id' => 7, 'post_id' => 9, 'content' => '@laura_s Sin coordinación no hay función posible.'],
        ['user_id' => 2, 'post_id' => 9, 'content' => 'La logística es tan importante como el espectáculo en sí.'],

        // Post 10 - sistemas modulares
        ['user_id' => 3, 'post_id' => 10, 'content' => 'Los sistemas modulares han revolucionado los circos modernos.'],
        ['user_id' => 5, 'post_id' => 10, 'content' => 'Ahora todo es más rápido, seguro y eficiente en cada ciudad.'],

        // Post 11 - efectos especiales
        ['user_id' => 2, 'post_id' => 11, 'content' => 'Los efectos de fuego y luz hacen que el circo sea una experiencia única.'],
        ['user_id' => 7, 'post_id' => 11, 'content' => 'Estoy interesado en aprender cómo sincronizáis efectos con acrobacias.'],
        ['user_id' => 5, 'post_id' => 11, 'content' => '@carlos_m Todo se programa con precisión para cada número del espectáculo.'],
    ];
 
        foreach ($comments as $comment) {
            Comment::firstOrCreate($comment);
        }
    }
}
