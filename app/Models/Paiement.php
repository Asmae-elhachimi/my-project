<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
     protected $primaryKey = 'id_paiement';

    protected $fillable = [
        'id_reservation',
        'montant',
        'date_paiement',
        'methode_paiement',
        'statut'
    ];
}
