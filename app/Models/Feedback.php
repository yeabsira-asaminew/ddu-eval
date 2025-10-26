<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedback';

    protected $fillable = [
        'employee_code',
        'reviewer',
        'phone',
        'feedback',
        'rate',
        'device_id',
    ];

    // Relationship to Employee
     public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_code', 'employee_code');
    }

    // Accessor for star icons (optional)
    public function getStarsAttribute()
    {
        return str_repeat('★', $this->rate) . str_repeat('☆', 5 - $this->rate);
    }
}
