<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Employee extends Model
{
    use HasFactory;

    // Fillable fields
    protected $fillable = [
        'employee_code',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'date_of_birth',
        'phone_number',
        'email',
        'photo',
        'qr_code',
        'status',
        'on_leave',
        'department_id',
        'position',
    ];


    // Optional: format date_of_birth
    protected $dates = ['date_of_birth'];

    /**
     * Boot method to generate employee code automatically
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($employee) {
            if (empty($employee->employee_code)) {
                $employee->employee_code = self::generateEmployeeCode();
            }
        });
    }

    /**
     * Generate employee code
     */
    public static function generateEmployeeCode()
    {
        $lastEmployee = self::orderBy('id', 'desc')->first();

        if ($lastEmployee && $lastEmployee->employee_code) {
            $lastNumber = (int) substr($lastEmployee->employee_code, 6);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        if ($nextNumber < 10000) {
            $formattedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        } else {
            $formattedNumber = (string) $nextNumber;
        }

        return 'DDUDCB' . $formattedNumber;
    }

    public function department()
{
    return $this->belongsTo(Department::class, 'department_id', 'id');
}


    public function receivedNotifications()
{
    return $this->hasMany(Notification::class, 'recipient_id');
}

public function sentNotifications()
{
    return $this->hasMany(Notification::class, 'sender_id');
}
    /**
     * Accessors
     */
    public function getFullNameAttribute()
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    public function getAgeAttribute()
    {
        return $this->date_of_birth->age;
    }

    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }

        return asset('images/default-avatar.png');
    }



    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'employee_code', 'employee_code');
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class, 'employee_code', 'employee_code');
    }
}
