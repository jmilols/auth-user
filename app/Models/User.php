<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    // Fields that can be mass assigned
    protected $fillable = [
        'name',
        'email',
        'password',
        'verification_token',
        'verification_token_expires',
        'reset_token',
        'reset_token_expires',
    ];

    // Fields to hide in JSON responses
    protected $hidden = [
        'password',
        'remember_token',
        'verification_token',
        'reset_token',
    ];

    // Automatically cast these fields to specific types
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Auto-hash passwords
            'verification_token_expires' => 'datetime',
            'reset_token_expires' => 'datetime',
        ];
    }
}
