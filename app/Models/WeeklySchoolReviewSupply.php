<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklySchoolReviewSupply extends Model
{
    protected $table = 'b0370_supply';

    protected $fillable = ['warehouse_name', 'pack_qty', 'lead_days', 'min_order', 'contract_until', 'quality_ok'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
