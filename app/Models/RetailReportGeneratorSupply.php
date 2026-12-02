<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailReportGeneratorSupply extends Model
{
    protected $table = 'b0050_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'last_cost', 'min_order', 'quality_ok', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
