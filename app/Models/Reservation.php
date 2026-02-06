<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'id_reservation';

    protected $fillable = [
        'date_debut',
        'date_fin',
        'justification',
        'statut',
        'user_id',
        'ressource_id'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    // RESERVER
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // CONCERNE
    public function ressource()
    {
        return $this->belongsTo(Ressource::class, 'ressource_id', 'id_ressource');
    }

    // PORTER_SUR
    public function decision()
    {
        return $this->hasOne(DecisionReservation::class, 'reservation_id', 'id_reservation');
    }
}
