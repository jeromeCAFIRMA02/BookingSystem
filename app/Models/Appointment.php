<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'fullname',
        'address',
        'phone',
        'consulting',
        'selected_date',
        'selected_time',
        'term_status',
        'id_front',
        'id_back',
        'appointment_approval'
    ];
}



