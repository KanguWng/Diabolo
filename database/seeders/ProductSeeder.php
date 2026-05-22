<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run() {
        $products = [

            // Acróbata vende material de trapecio
            [
                'user_id'     => 4,
                'title'       => 'Trapecio profesional de acero reforzado',
                'subtitle'    => 'Equipo aéreo de alto rendimiento',
                'condition'   => 'Usado',
                'image'       => 'products/trapecio.jpg',
                'description' => 'Trapecio usado en espectáculos profesionales. Cuerdas de alta resistencia y barra de acero. Ideal para números aéreos y entrenamiento avanzado.',
                'price'       => 420.00,
            ],
            [
                'user_id'     => 4,
                'title'       => 'Arnés de seguridad para acrobacias aéreas',
                'subtitle'    => 'Protección certificada para altura',
                'condition'   => 'Como nuevo',
                'image'       => 'products/arnes.jpg',
                'description' => 'Arnés certificado para trabajo aéreo en altura. Ajustable, cómodo y en perfecto estado. Usado en giras de circo contemporáneo.',
                'price'       => 150.00,
            ],
            [
                'user_id'     => 4,
                'title'       => 'Red de seguridad para salto acrobático',
                'subtitle'    => 'Sistema de protección profesional',
                'condition'   => 'Usado',
                'image'       => 'products/red-seguridad.jpg',
                'description' => 'Red profesional para números de caída y salto. Alta resistencia, utilizada en espectáculos itinerantes. Incluye sistema de anclaje.',
                'price'       => 300.00,
            ],

            // Ilusionista vende material de magia
            [
                'user_id'     => 3,
                'title'       => 'Maletín de ilusionismo profesional',
                'subtitle'    => 'Kit completo para magia de escenario',
                'condition'   => 'Usado',
                'image'       => 'products/maletin-magia.jpg',
                'description' => 'Set completo de trucos de magia de escenario: cartas, cuerdas, pañuelos y compartimentos secretos. Ideal para magos principiantes y avanzados.',
                'price'       => 95.00,
            ],
            [
                'user_id'     => 3,
                'title'       => 'Caja de desaparición portátil',
                'subtitle'    => 'Ilusión clásica de escapismo',
                'condition'   => 'Usado',
                'image'       => 'products/caja-magica.jpg',
                'description' => 'Caja de ilusionismo para trucos de desaparición. Estructura ligera y desmontable, perfecta para espectáculos de calle y circo.',
                'price'       => 180.00,
            ],

            // Artista de maquillaje vende material de caracterización
            [
                'user_id'     => 6,
                'title'       => 'Kit profesional de maquillaje de payaso',
                'subtitle'    => 'Caracterización completa de circo',
                'condition'   => 'Nuevo',
                'image'       => 'products/maquillaje-payaso.jpg',
                'description' => 'Set completo de maquillaje resistente al sudor para personajes de circo. Incluye pinturas faciales, narices rojas y esponjas.',
                'price'       => 40.00,
            ],
            [
                'user_id'     => 6,
                'title'       => 'Peluca multicolor de payaso profesional',
                'subtitle'    => 'Estilo clásico de circo',
                'condition'   => 'Como nuevo',
                'image'       => 'products/peluca-payaso.jpg',
                'description' => 'Peluca sintética de alta calidad, colores vivos. Usada en espectáculos de circo tradicional y animación infantil.',
                'price'       => 25.00,
            ],

            // Técnico de escenario vende material técnico de circo
            [
                'user_id'     => 7,
                'title'       => 'Sistema de luces LED para escenario de circo',
                'subtitle'    => 'Iluminación profesional programable',
                'condition'   => 'Usado',
                'image'       => 'products/luces-circo.jpg',
                'description' => 'Kit de iluminación LED programable para espectáculos. Ideal para shows nocturnos, con múltiples efectos de color.',
                'price'       => 260.00,
            ],
            [
                'user_id'     => 7,
                'title'       => 'Sistema de sonido portátil para espectáculos',
                'subtitle'    => 'Audio potente para eventos itinerantes',
                'condition'   => 'Usado',
                'image'       => 'products/sonido-circo.jpg',
                'description' => 'Equipo de sonido compacto para circos itinerantes. Potencia alta, fácil transporte y conexión Bluetooth.',
                'price'       => 220.00,
            ],

            // Director de circo vende infraestructura
            [
                'user_id'     => 2,
                'title'       => 'Carpa de circo mediana 20m x 30m',
                'subtitle'    => 'Estructura profesional completa',
                'condition'   => 'Usado',
                'image'       => 'products/carpa-circo.jpg',
                'description' => 'Carpa profesional resistente al viento y la lluvia. Incluye estructura metálica y lona ignífuga. Ideal para circos medianos.',
                'price'       => 5000.00,
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate($product);
        }
    }
}