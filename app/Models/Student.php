<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Authenticatable
{
    protected $primaryKey = 'student_id';

    protected $table = 'students';
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $fillable = [
        'student_name',
        'student_profile',
        'student_email',
        'password',
    ];

    public function contributors(): HasMany
    {
        return $this->hasMany(Contributor::class, 'student_id', 'student_id');
    }
}
