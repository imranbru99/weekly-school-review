<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklySchoolReviewParty extends Model
{
    protected $table = 'b0370_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'active_student', 'account_name', 'balance_due'];

    protected $casts = ['active_student' => 'boolean', 'balance_due' => 'decimal:2'];
}
