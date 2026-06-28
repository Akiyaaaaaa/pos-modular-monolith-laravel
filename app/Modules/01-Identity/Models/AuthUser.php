<?php

namespace App\Modules\Identity\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class AuthUser extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'auth_users';
    
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id', 'employee_id', 'email', 'password', 'pos_pin', 'is_active', 'role_code'
    ];

    protected $hidden = [
        'password',
        'pos_pin',
    ];
}
