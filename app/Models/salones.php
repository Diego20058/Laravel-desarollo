<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class salones extends Model
{
    /** @use HasFactory<\Database\Factories\SalonesFactory> */
    use HasFactory;
    protected $fillable =['nombre', 'capacidad', 'edificio'];
}
