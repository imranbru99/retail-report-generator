<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailReportGeneratorRecord extends Model
{
    protected $table = 'b0050_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'taxable_item', 'opened_on', 'sequence_no'];

    protected $casts = ['taxable_item' => 'boolean', 'opened_on' => 'date'];
}
