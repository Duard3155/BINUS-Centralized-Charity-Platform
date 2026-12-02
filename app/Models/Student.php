<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $primaryKey = 'student_id';

    protected $hidden = ['password'];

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
