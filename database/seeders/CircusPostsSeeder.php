<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;

class CircusPostsSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Usuarios extra para comentarios
        |--------------------------------------------------------------------------
        */

        $commentUsers = [
            [
                'name' => 'Nico Balance',
                'username' => 'nico.balance',
                'email' => 'nico.balance@diabolo.test',
                'role' => 'worker',
                'description' => 'Artista de equilibrio y movimiento escénico.',
            ],
            [
                'name' => 'Mara Stageflow',
                'username' => 'mara.stageflow',
                'email' => 'mara.stageflow@diabolo.test',
                'role' => 'worker',
                'description' => 'Creadora escénica centrada en cuerpo y presencia.',
            ],
            [
                'name' => 'Marta Perform',
                'username' => 'marta.perform',
                'email' => 'marta.perform@diabolo.test',
                'role' => 'worker',
                'description' => 'Performer interesada en improvisación y escena viva.',
            ],
            [
                'name' => 'Sofia Frame',
                'username' => 'sofia.frame',
                'email' => 'sofia.frame@diabolo.test',
                'role' => 'worker',
                'description' => 'Creadora visual y observadora de escena contemporánea.',
            ],
            [
                'name' => 'Lucas Street',
                'username' => 'lucas.street',
                'email' => 'lucas.street@diabolo.test',
                'role' => 'worker',
                'description' => 'Artista de calle y circo urbano.',
            ],
        ];

        foreach ($commentUsers as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                array_merge($userData, [
                    'password' => Hash::make('password'),
                ])
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Posts
        |--------------------------------------------------------------------------
        */

        $posts = [
            [
                'author_id' => 10,
                'title' => '🔥 La primera chispa en escena',
                'description' => 'Ayer por la noche realicé mi primer espectáculo en solitario de manipulación de fuego en Valencia. Ha sido un momento muy importante para mí, donde por fin he podido mostrar todo el trabajo de entrenamiento y preparación de estos últimos meses.

He combinado malabares técnicos con coreografía escénica, buscando no solo impresionar visualmente, sino también crear un ritmo que mantuviera al público dentro del show en todo momento. Sentir el fuego tan cerca mientras controlas cada movimiento es una experiencia difícil de explicar.

Este es solo el inicio de lo que quiero construir dentro del mundo del performance con fuego.',
                'comments' => [
                    [
                        'username' => 'clara.aerial',
                        'content' => 'Qué pasada verte en escena… la forma en la que controlas el ritmo del fuego parece casi coreografía aérea pero en tierra ✨',
                    ],
                    [
                        'username' => 'nico.balance',
                        'content' => 'Esto es muy serio ya. El control que tienes con el movimiento es brutal, parece que el fuego responde a ti',
                    ],
                ],
            ],
            [
                'author_id' => 11,
                'title' => '🪶 Volver a flotar',
                'description' => 'Después de un tiempo alejada de la escena por motivos de recuperación física, he vuelto poco a poco al trapecio.

Estos días he estado trabajando en nuevas piezas donde intento entender mi cuerpo desde otro lugar, más consciente, más lento, pero también más honesto. No es un regreso de golpe, sino un proceso.

He sentido que esta etapa me está llevando a un lenguaje más emocional dentro del aire, más conectado con la narrativa del movimiento.

Estoy feliz de poder volver a entrenar y crear de nuevo.',
                'comments' => [
                    [
                        'username' => 'aina.fireflow',
                        'content' => 'Qué importante esto… volver sin prisa cambia completamente la forma de moverse. Se nota mucho en lo que estás creando ✨',
                    ],
                    [
                        'username' => 'nico.balance',
                        'content' => 'Esto tiene mucho sentido. Cuando bajas el ritmo, el cuerpo empieza a contar otra historia. Se nota que estás en otra etapa creativa',
                    ],
                    [
                        'username' => 'mara.stageflow',
                        'content' => 'Me emociona leerte, esa forma de hablar del cuerpo es muy real. Se siente muy honesto todo lo que estás construyendo',
                    ],
                ],
            ],
            [
                'author_id' => 12,
                'title' => '🤡 El error también actúa',
                'description' => 'Hoy he salido a actuar sin número cerrado. Solo una idea base… y muchas ganas de jugar.

He estado probando cosas nuevas con el público, dejando que todo pase más de lo que normalmente controlo. Ha habido momentos caóticos, silencios raros y también risas que no estaban previstas.

Cada vez tengo más claro que el clown no va de hacerlo perfecto, sino de sostener lo que pasa, incluso cuando no sale como esperabas.

Hoy el error no ha sido fallo, ha sido material.

Seguimos.',
                'comments' => [
                    [
                        'username' => 'aina.fireflow',
                        'content' => 'Eso es lo más difícil, sostener el momento cuando todo se cae 🔥',
                    ],
                    [
                        'username' => 'clara.aerial',
                        'content' => 'Me encanta esto… cuando dejas de controlar es cuando aparece lo real',
                    ],
                    [
                        'username' => 'nico.balance',
                        'content' => 'El equilibrio también está en eso, en adaptarte al caos',
                    ],
                    [
                        'username' => 'marta.perform',
                        'content' => 'Literalmente el mejor tipo de actuación, cuando no sabes qué va a pasar',
                    ],
                    [
                        'username' => 'sofia.frame',
                        'content' => 'Esto es cine directamente. No parece performance, parece una escena de película grabada en tiempo real',
                    ],
                    [
                        'username' => 'lucas.street',
                        'content' => 'Leo siempre lleva el clown a otro nivel, parece improvisado pero tiene mucha verdad detrás',
                    ],
                ],
            ],
        ];

        foreach ($posts as $postData) {
            $post = Post::updateOrCreate(
                [
                    'user_id' => $postData['author_id'],
                    'title' => $postData['title'],
                ],
                [
                    'user_id' => $postData['author_id'],
                    'title' => $postData['title'],
                    'description' => $postData['description'],
                ]
            );

            foreach ($postData['comments'] as $commentData) {
                $commentUser = User::where('username', $commentData['username'])->first();

                if (!$commentUser) {
                    continue;
                }

                Comment::updateOrCreate(
                    [
                        'user_id' => $commentUser->id,
                        'post_id' => $post->id,
                        'content' => $commentData['content'],
                    ],
                    [
                        'user_id' => $commentUser->id,
                        'post_id' => $post->id,
                        'content' => $commentData['content'],
                    ]
                );
            }
        }
    }
}