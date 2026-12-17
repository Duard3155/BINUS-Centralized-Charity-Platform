<?php

namespace App\Models;

// User intead of Model bc admin model can now be used
// by Laravel's auth system
use Illuminate\Foundation\Auth\User;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'admins';
    protected $primaryKey = 'admin_id';
    protected $fillable = [
        'admin_name',
        'admin_email',
        'password',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
}
