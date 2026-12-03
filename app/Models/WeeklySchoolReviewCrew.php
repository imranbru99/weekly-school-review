<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklySchoolReviewCrew extends Model
{
    protected $table = 'b0370_crew';

    protected $fillable = ['station_name', 'badge_code', 'emergency_name', 'hourly_rate', 'hired_on', 'hours_week'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
