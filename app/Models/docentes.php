<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class docentes extends Model
{
    /** @use HasFactory<\Database\Factories\DocentesFactory> */
    use HasFactory;
    protected $fillable =['nombre_docente','facultad','area_experiencia', 'nivel_academico', 'correo'];
}
