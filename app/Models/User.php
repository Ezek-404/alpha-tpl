<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'password',
    ];

    public function isAdministrator(): bool
    {
        return strtolower((string) $this->role) === 'administrator';
    }

    public function isEncoder(): bool
    {
        return strtolower((string) $this->role) === 'encoder';
    }

    protected $hidden = [
        'password',
        'remember_token',
    ];
}