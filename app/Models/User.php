<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'dni',
        'nombres',
        'apellidos',
        'telefono',
        'direccion',
        'fecha_nacimiento', // 👈 Nuevo
        'genero' 
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPaciente()
    {
        return $this->role === 'paciente';
    }

    public function citas()
    {
        return $this->hasMany(\App\Models\Cita::class, 'user_id');
    }
}