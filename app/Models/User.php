<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users'; // table Laravel
    protected $primaryKey = 'id'; // clé primaire standard

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'img',
        'password',
        'user_type',
        'role',
        'statut',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    // GERER
    public function categories()
    {
        return $this->hasMany(CategorieRessource::class, 'user_id');
    }

    // RESERVER
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'user_id');
    }

    // DECIDER
    public function decisions()
    {
        return $this->hasMany(DecisionReservation::class, 'user_id');
    }

    // RECEVOIR
    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }
}
