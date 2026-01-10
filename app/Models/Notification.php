<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'notif_id';

    protected $fillable = [
        'user_id',
        'message',
        'status',
        'context_type',
        'context_id',
        'event_key'
    ];


    public $timestamps = true;
}
