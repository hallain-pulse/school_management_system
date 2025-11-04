<?php

namespace App\Models;

use Illuminate\Foundation\Auth\Useri as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    
    protected $table = 'users';
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    protected $hidden = [
        'password',
    ];

    // Relation with Role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
}

