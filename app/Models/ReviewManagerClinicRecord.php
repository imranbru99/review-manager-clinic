<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerClinicRecord extends Model
{
    protected $table = 'b0338_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'channel_name', 'renewal_on', 'sequence_no'];

    protected $casts = ['fee_amount' => 'decimal:2', 'renewal_on' => 'date'];
}
