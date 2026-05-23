<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vehicule;
use Illuminate\Support\Facades\DB;

class VehiculeSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Vehicule::truncate(); // تمسح جميع السيارات القديمة
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $vehicules = [
            [
                'marque' => 'Dacia Logan',
                'modele' => '2022',
                'type' => 'manuelle',
                'prix_min' => 250,
                'prix_max' => 250,
                'image' => 'Car1.jpeg',
                'statut' => 'Disponible'
            ],
            [
                'marque' => 'Dacia Logan',
                'modele' => '2025',
                'type' => 'manuelle',
                'prix_min' => 300,
                'prix_max' => 300,
                'image' => 'Car2.jpeg',
                'statut' => 'Disponible'
            ],
            [
                'marque' => 'Duster',
                'modele' => '2023',
                'type' => 'automatique',
                'prix_min' => 350,
                'prix_max' => 400,
                'image' => 'Car3.jpeg',
                'statut' => 'Disponible'
            ],
            [
                'marque' => 'Clio5',
                'modele' => '2026',
                'type' => 'manuelle',
                'prix_min' => 300,
                'prix_max' => 300,
                'image' => 'Car4.jpeg',
                'statut' => 'Disponible'
            ],
            [
                'marque' => 'Clio5',
                'modele' => '2026',
                'type' => 'manuelle',
                'prix_min' => 300,
                'prix_max' => 300,
                'image' => 'Car5.jpeg',
                'statut' => 'Disponible'
            ],
            [
                'marque' => 'Clio5 ww',
                'modele' => '2022',
                'type' => 'manuelle',
                'prix_min' => 350,
                'prix_max' => 350,
                'image' => 'Car6.jpeg',
                'statut' => 'Disponible'
            ],
             
            [
                'marque' => 'Accent',
                'modele' => '2023',
                'type' => 'automatique',
                'prix_min' => 350,
                'prix_max' => 400,
                'image' => 'Car7.jpeg',
                'statut' => 'Disponible'
            ],
            [
                'marque' => 'Dacia Sandero',
                'modele' => '2023',
                'type' => 'manuelle',
                'prix_min' => 300,
                'prix_max' => 300,
                'image' => 'Car8.jpeg',
                'statut' => 'Disponible'
            ],
            [
                'marque' => 'Clio5',
                'modele' => '2022',
                'type' => 'manuelle',
                'prix_min' => 300,
                'prix_max' => 300,
                'image' => 'Car9.jpeg',
                'statut' => 'Disponible'
            ],
              
        ];

        // استعمل create باش كل سيارة تولد جديدة
        foreach ($vehicules as $v) {
            Vehicule::create($v);
            
        }
    }
}