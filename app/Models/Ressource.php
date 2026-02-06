<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ressource extends Model
{
    protected $table = 'ressources';
    protected $primaryKey = 'id_ressource';
    public $timestamps = false;

    protected $fillable = [
        'nom',
        'img',
        'description',
        'cpu',
        'ram',
        'capacite_stockage',
        'bande_passante',
        'os',
        'localisation',
        'statut',
        'date_creation',
        'date_modification',
        'id_categorie'
    ];

    // CLASSER
    public function categorie()
    {
        return $this->belongsTo(CategorieRessource::class, 'id_categorie');
    }

    // CONCERNE
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_ressource');
    }

    // PLANIFIER
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class, 'id_ressource');
    }
}
