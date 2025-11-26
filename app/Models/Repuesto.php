<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repuesto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'tipo',
        'precio',
        'stock',
        'fecha_registro',
        'imagen'
    ];

  
    protected $dates = ['fecha_registro'];
}