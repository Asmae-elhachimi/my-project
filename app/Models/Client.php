<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table = 'clients';  
    protected $primaryKey = 'id_client';

    protected $fillable = [
        'nom',
        'prenom',
        'email',   
        'cin',
        'cin_valable',
        'adresse',
        'permis',
        'permis_valable',
        'passeport',
        'telephone'
    ];

    // ================= RELATIONS =================

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_client', 'id_client');
    }

    public function factures()
    {
        return $this->hasManyThrough(
            Facture::class,
            Reservation::class,
            'id_client',
            'id_reservation',
            'id_client',
            'id_reservation'
        );
    }
}