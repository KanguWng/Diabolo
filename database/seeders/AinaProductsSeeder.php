<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class AinaProductsSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'user_id' => 10,
                'title' => 'Set de poi de fuego',
                'subtitle' => 'Pack 1 · Nivel intermedio',
                'condition' => 'Usado',
                'description' => 'Set de poi de fuego pensado para práctica y espectáculo escénico. Diseñado para disciplinas de manipulación de fuego, permite trabajar coordinación, ritmo y fluidez en movimiento. Ideal para artistas con experiencia que buscan un material fiable para entrenamientos y actuaciones en directo.',
                'price' => 50,
            ],
            [
                'user_id' => 10,
                'title' => 'Staff de fuego',
                'subtitle' => 'Pack 1 · 120 cm aprox.',
                'condition' => 'Usado',
                'description' => 'Bastón de fuego utilizado en espectáculos de circo contemporáneo y performance escénica. Permite trabajar giros, lanzamientos y coreografías de movimiento con fuego controlado. Conserva buena estructura y estabilidad.',
                'price' => 60,
            ],
            [
                'user_id' => 10,
                'title' => 'Body de lentejuelas',
                'subtitle' => 'Talla S/M · Escenario',
                'condition' => 'Usado',
                'description' => 'Body de lentejuelas diseñado para actuaciones escénicas, espectáculos de circo, danza o performance visual. Su acabado reflectante genera impacto bajo luces de escenario. Usado en buen estado, sin roturas.',
                'price' => 45,
            ],
            [
                'user_id' => 10,
                'title' => 'Maleta de equipo',
                'subtitle' => 'Mediana · Transporte técnico',
                'condition' => 'Usado',
                'description' => 'Maleta rígida utilizada para transporte de material escénico y técnico. Pensada para proteger herramientas de circo, fuego o utilería durante giras y desplazamientos. Presenta signos de uso pero sigue siendo operativa.',
                'price' => 30,
            ],
            [
                'user_id' => 10,
                'title' => 'Máquina de humo',
                'subtitle' => '220V · Incluye cable',
                'condition' => 'Usado',
                'description' => 'Máquina de humo diseñada para espectáculos en vivo, performances y eventos escénicos. Genera una niebla densa y uniforme que potencia la iluminación y transforma la atmósfera del espacio. Funcionamiento correcto.',
                'price' => 75,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                [
                    'user_id' => $product['user_id'],
                    'title' => $product['title'],
                ],
                $product
            );
        }
    }
}