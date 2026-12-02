<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailReportGeneratorDiary extends Model
{
    protected $table = 'b0050_diary';

    protected $fillable = ['entry_title', 'happened_at', 'follow_up_on', 'attachment_ref', 'minutes_spent', 'next_step'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
