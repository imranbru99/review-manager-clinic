<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerClinicCrew extends Model
{
    protected $table = 'b0338_crew';

    protected $fillable = ['station_name', 'overtime_ok', 'badge_code', 'emergency_name', 'shift_name', 'hours_week'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
