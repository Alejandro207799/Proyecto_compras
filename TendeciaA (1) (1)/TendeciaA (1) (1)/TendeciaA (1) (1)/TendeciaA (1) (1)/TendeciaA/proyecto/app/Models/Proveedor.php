<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use HasFactory;

    // Indicamos el nombre exacto de la tabla en phpMyAdmin
    protected $table = 'proveedores';

    // Definimos los campos que se pueden llenar (ajusta según tu DB)
    protected $fillable = ['nombre', 'telefono', 'email'];
}