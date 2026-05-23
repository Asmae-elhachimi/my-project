<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
{


    // --- ADMIN (مهم بزاف) ---
    DB::table('administrateurs')->updateOrInsert(
      ['Email' => 'admin@gmail.com'],
      [
        'Nom' => 'Admin',
        'Mot_de_Passe' => Hash::make('123456'),
        'Date_Creation' => now()
    ]
    );
    // --- CLIENT (خاص يجي الأول) ---
    DB::table('clients')->updateOrInsert(
        ['cin' => 'AB123456'],
        [
            'nom' => 'Asmae',
            'prenom' => 'El Hachimi',
            'email' => 'asmae@test.com',  
            'cin' => 'AB123456',
            'cin_valable' => now()->addYear(),
            'adresse' => 'Safi',
            'permis' => 'P987654',
            'permis_valable' => now()->addYear(),
            'passeport' => 'P12345678',
            'telephone' => '0612345678',
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );

    // --- SEED VEHICULES ---
    $this->call([
        VehiculeSeeder::class,
        VehiculeImagesSeeder::class,
    ]);

    // --- RESERVATION (clean version) ---
    DB::table('reservations')->updateOrInsert(
        [
            'id_client' => 1,
            'id_vehicule' => 1,
            'date_debut' => '2026-03-20',
        ],
        [
            'date_fin' => '2026-03-25',
            'statut' => 'Active',
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );

    // --- PAIEMENT ---
    DB::table('paiements')->updateOrInsert(
        ['id_reservation' => 1],
        [
            'montant' => 500,
            'date_paiement' => null,
            'methode_paiement' => null,
            'statut' => 'EnAttente',
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );

    // --- FACTURE ---
    DB::table('factures')->updateOrInsert(
        ['id_reservation' => 1],
        [
            'prix_ht' => 500,
            'tva' => 20,
            'prix_ttc' => 600,
            'etat_paiement' => 'NonPaye',
            'date_facture' => now(),
            'date_paiement' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]
    );
}
}