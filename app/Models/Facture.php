<?php
 namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facture extends Model
{
    protected $primaryKey = 'id_facture';
    protected $fillable = [
        'id_reservation',
        'prix_ht',
        'tva',
        'prix_ttc',
        'etat_paiement',
        'date_facture',
        'date_paiement'
    ];

    // Relation avec la réservation
    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'id_reservation');
    }
}