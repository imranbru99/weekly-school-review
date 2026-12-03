<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklySchoolReviewRecord extends Model
{
    protected $table = 'b0370_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'present_flag', 'window_end', 'condition_note'];

    protected $casts = ['session_on' => 'date', 'present_flag' => 'boolean', 'window_end' => 'datetime'];
}
