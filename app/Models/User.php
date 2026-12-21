<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'laboratorio_id',
        'otp_enabled',
        'mfa_method',
        'google2fa_secret',
        'otp_code',
        'otp_expires_at',
    ];
    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'otp_enabled' => 'boolean',
        'otp_expires_at' => 'datetime',
    ];
    
    public function laboratorio()
    {
        return $this->belongsTo(Laboratorio::class);
    }
}
