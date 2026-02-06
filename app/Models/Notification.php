<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'id_notification';

    protected $fillable = [
        'titre',
        'message',
        'type',
        'lu',
        'user_id'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    // RECEVOIR
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
