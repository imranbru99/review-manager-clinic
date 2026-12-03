<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerClinicCash extends Model
{
    protected $table = 'b0338_cash';

    protected $fillable = ['currency_code', 'money_note', 'issued_on', 'tax_amount', 'money_state', 'chase_on'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'chase_on' => 'date'];
}
