<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailReportGeneratorParty extends Model
{
    protected $table = 'b0050_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'opted_in', 'phone_no'];

    protected $casts = ['last_visit_on' => 'date', 'opted_in' => 'boolean'];
}
