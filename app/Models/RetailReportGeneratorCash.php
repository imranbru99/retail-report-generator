<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailReportGeneratorCash extends Model
{
    protected $table = 'b0050_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'tax_amount', 'currency_code', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
