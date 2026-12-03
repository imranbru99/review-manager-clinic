<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerClinicDiary extends Model
{
    protected $table = 'b0338_diary';

    protected $fillable = ['owner_name', 'location_name', 'follow_up_on', 'witness_name', 'minutes_spent', 'next_step'];

    protected $casts = ['follow_up_on' => 'date'];
}
