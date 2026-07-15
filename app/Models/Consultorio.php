<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultorio extends Model
{
    use HasFactory;

    protected $table = 'consultorios'; // <= Especifica el nombre exacto de la tabla

    protected $fillable = [
        'numero',
        'descripcion',
        'activo'
    ];

    public function citas()
    {
        return $this->hasMany(Cita::class, 'consultorio_id');
    }
}