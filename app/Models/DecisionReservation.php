<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DecisionReservation extends Model
{
    protected $table = 'decision_reservations';
    protected $primaryKey = 'id_decision';

    protected $fillable = [
        'decision',
        'commentaire',
        'date_decision',
        'reservation_id',
        'user_id'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    // PORTER_SUR
    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'reservation_id', 'id_reservation');
    }

    // DECIDER
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
