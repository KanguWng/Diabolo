<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OfferInscription;

class OfferInscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Workers: Laura (3), Miguel (4), Sofía (6), Diego (7)
        // Ofertas: 1..7 (ver JobOfferSeeder)
        $inscriptions = [
            // Laura aplica a ofertas de desarrollo
            ['user_id' => 3, 'job_id' => 1, 'state' => 'pending'],   // Laravel Junior de Carlos
            ['user_id' => 3, 'job_id' => 2, 'state' => 'accepted'],  // Frontend Vue de Carlos
            ['user_id' => 3, 'job_id' => 7, 'state' => 'pending'],   // UX/UI de TechForge
 
            // Miguel aplica a ofertas creativas / datos
            ['user_id' => 4, 'job_id' => 4, 'state' => 'rejected'],  // Data Analyst de Innovatech
            ['user_id' => 4, 'job_id' => 7, 'state' => 'pending'],   // UX/UI de TechForge
 
            // Sofía aplica a diseño y consultoría
            ['user_id' => 6, 'job_id' => 7, 'state' => 'accepted'],  // UX/UI de TechForge
            ['user_id' => 6, 'job_id' => 2, 'state' => 'pending'],   // Frontend Vue de Carlos
 
            // Diego aplica a ofertas técnicas
            ['user_id' => 7, 'job_id' => 1, 'state' => 'accepted'],  // Laravel Junior de Carlos
            ['user_id' => 7, 'job_id' => 5, 'state' => 'pending'],   // Consultor IT TechForge
            ['user_id' => 7, 'job_id' => 6, 'state' => 'accepted'],  // DevOps TechForge
        ];
 
        foreach ($inscriptions as $inscription) {
            OfferInscription::firstOrCreate($inscription);
        }
    }
}
