<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailReportGeneratorCrew extends Model
{
    protected $table = 'b0050_crew';

    protected $fillable = ['crew_name', 'shift_name', 'phone_no', 'hired_on', 'hours_week', 'badge_code'];

    protected $casts = ['hired_on' => 'date'];
}
