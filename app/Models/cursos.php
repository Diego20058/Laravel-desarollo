<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cursos extends Model
{
    /** @use HasFactory<\Database\Factories\CursosFactory> */
    use HasFactory;
    protected $fillable =['nombre', 'codigo', 'detalles'];
}
