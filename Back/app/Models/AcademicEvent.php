<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicEvent extends Model
{
    protected $fillable = [
        'title', 'description', 'event_date', 'time',
        'location', 'type', 'status', 'color',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];
}
