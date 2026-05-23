<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
     protected $primaryKey = 'id_reservation';
   
     protected $fillable = [
        'id_client',
        'id_vehicule',
        'date_debut',
        'date_fin',
        'statut'
    ];

    public $timestamps = true;

      public function client()
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    public function vehicule()
    {
        return $this->belongsTo(Vehicule::class, 'id_vehicule', 'id_vehicule');
    }

    public function paiement()
    {
        return $this->hasOne(Paiement::class, 'id_reservation', 'id_reservation');
    }

    public function facture()
    {
        return $this->hasOne(Facture::class, 'id_reservation', 'id_reservation');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}