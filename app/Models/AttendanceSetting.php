<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceSetting extends Model
{
    use HasFactory;

    protected $fillable = ['morning_entry','afternoon_entry','grace_time','exception_days'];
    protected $casts = [
        'exception_days' => 'array', // e.g. {"friday_morning":true, "saturday_afternoon":false}
    ];
}
