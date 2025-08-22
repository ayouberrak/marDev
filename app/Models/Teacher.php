<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Teacher extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'user_id',
        'employee_number',
        'first_name',
        'last_name',
        'email',
        'phone',
        'specialty',
        'department',
        'bio',
        'password'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relations existantes...

    /**
     * Get the courses taught by the teacher.
     */
    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    /**
     * Get the grades associated with the teacher through the courses they teach.
     */
    public function grades()
    {
        return $this->hasManyThrough(Grade::class, Course::class);
    }
}