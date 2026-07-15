<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    use HasFactory;

    protected $table = 'citas'; // <= Asegura el nombre correcto

    protected $fillable = [
        'user_id',
        'doctor_id',
        'consultorio_id',
        'fecha_hora',
        'estado',
        'motivo'
    ];

    protected $casts = [
        'fecha_hora' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function doctor()
    {
        return $this->belongsTo(\App\Models\Doctor::class);
    }

    public function consultorio()
    {
        return $this->belongsTo(\App\Models\Consultorio::class);
    }
}