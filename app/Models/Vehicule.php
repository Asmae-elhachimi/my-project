<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicule extends Model
{
    protected $primaryKey = 'id_vehicule';

    protected $fillable = [
        'marque',
        'modele',
        'type',
        'prix_min',
        'prix_max',
        'image'
    ];

  public function reservations()
{
    return $this->hasMany(Reservation::class, 'id_vehicule', 'id_vehicule');
}

    public function isCurrentlyAvailable()
{
    return !$this->reservations()
        ->whereDate('date_debut', '<=', now())
        ->whereDate('date_fin', '>=', now())->exists();
}
}