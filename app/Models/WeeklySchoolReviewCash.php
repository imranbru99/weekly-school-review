<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklySchoolReviewCash extends Model
{
    protected $table = 'b0370_cash';

    protected $fillable = ['currency_code', 'late_fee', 'due_on', 'net_amount', 'method_name', 'receipt_sent'];

    protected $casts = ['late_fee' => 'decimal:2', 'due_on' => 'date', 'net_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
