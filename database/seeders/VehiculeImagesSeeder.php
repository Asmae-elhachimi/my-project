<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VehiculeImagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Voiture 1
        DB::table('vehicules')->where('id_vehicule', 1)->update([
            'image' => 'car1.jpeg',
            'image1' => 'car1_2.jpeg',
            'image2' => 'car1_3.jpeg',
            'image3' => 'car1_4.jpeg',
        ]);

        // Voiture 2
        DB::table('vehicules')->where('id_vehicule', 2)->update([
            'image' => 'car2.jpeg',
            'image1' => 'car2_2.jpeg',
            'image2' => 'car2_3.jpeg',
            'image3' => 'car2_4.jpeg',
        ]);

        // Voiture 3
        
        DB::table('vehicules')->where('id_vehicule', 3)->update([
            'image' => 'car3.jpeg',
            'image1' => 'car3_2.jpeg',
            'image2' => 'car3_3.jpeg',
            
        ]);

        // Voiture 4
        DB::table('vehicules')->where('id_vehicule', 4)->update([
            'image' => 'car4.jpeg',
            'image1' => 'car4_2.jpeg',
            'image2' => 'car4_3.jpeg',
            'image3' => 'car4_4.jpeg',
        ]);

        // Voiture 5
        DB::table('vehicules')->where('id_vehicule', 5)->update([
            'image' => 'car5.jpeg',
            'image1' => 'car5_2.jpeg',
            'image2' => 'car5_3.jpeg',
            'image3' => 'car5_4.jpeg',
        ]);

        // Voiture 6
        DB::table('vehicules')->where('id_vehicule', 6)->update([
            'image' => 'car6.jpeg',
            'image1' => 'car6_2.jpeg',
            'image2' => 'car6_3.jpeg',
            'image3' => 'car6_4.jpeg',
        ]);

        // Voiture 7
        DB::table('vehicules')->where('id_vehicule', 7)->update([
            'image' => 'car7.jpeg',
            'image1' => 'car7_2.jpeg',
            'image2' => 'car7_3.jpeg',
            'image3' => 'car7_4.jpeg',
        ]);

        // Voiture 8
        DB::table('vehicules')->where('id_vehicule', 8)->update([
            'image' => 'car8.jpeg',
            'image1' => 'car8_2.jpeg',
            'image2' => 'car8_3.jpeg',
            'image3' => 'car8_4.jpeg',
        ]);

        // Voiture 9
        DB::table('vehicules')->where('id_vehicule', 9)->update([
            'image' => 'car9.jpeg',
            'image1' => 'car9_2.jpeg',
            'image2' => 'car9_3.jpeg',
            'image3' => 'car9_4.jpeg',
        ]);

        // Voiture 10
        DB::table('vehicules')->where('id_vehicule', 10)->update([
            'image' => 'car10.jpeg',
            'image1' => 'car10_2.jpeg',
            'image2' => 'car10_3.jpeg',
            'image3' => 'car10_4.jpeg',
        ]);
    }
}