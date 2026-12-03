<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerClinicParty extends Model
{
    protected $table = 'b0338_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'consent_on_file', 'contact_name', 'reference_code'];

    protected $casts = ['consent_on_file' => 'boolean'];
}
