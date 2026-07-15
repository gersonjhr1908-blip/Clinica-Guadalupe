<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    protected $table = 'doctores'; // <= Especifica el nombre exacto de la tabla

    protected $fillable = [
        'dni',
        'nombres',
        'apellidos',
        'email',
        'telefono',
        'especialidad',
        'licencia_medica'
    ];

    public function citas()
    {
        return $this->hasMany(Cita::class, 'doctor_id');
    }
}