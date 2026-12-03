<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewManagerClinicSupply extends Model
{
    protected $table = 'b0338_supply';

    protected $fillable = ['sku_code', 'contact_name', 'min_order', 'warehouse_name', 'supply_note', 'currency_code'];

    protected $casts = [];
}
