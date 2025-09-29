<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function employees()
{
    return $this->hasMany(Employee::class);
}

    public function notifications()
    {
        return $this->belongsToMany(Notification::class, 'department_notification');
    }

     public function users() 
    {
        return $this->hasMany(User::class);
    }

}
