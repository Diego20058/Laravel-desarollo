<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Model\Profile;
use App\Model\Faculty;
use App\Model\Curso;
use App\Models\Alumno;

class Alumno extends Model
{
    /** @use HasFactory<\Database\Factories\AlumnoFactory> */
    use HasFactory;
    protected $fillable =['nombre', 'facultad', 'correo', 'telefono'];

    public function profile(){
        return $this->hasOne(Profile::class);
    }   

    public function faculty(){
        return $this->belongsTo(Faculty::class);


    }   

    public function cursos(){
        return $this->belongsToMany(Curso::class);
    }
    
}
