<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklySchoolReviewDiary extends Model
{
    protected $table = 'b0370_diary';

    protected $fillable = ['owner_name', 'closed_flag', 'witness_name', 'attachment_ref', 'cost_impact', 'next_step'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
