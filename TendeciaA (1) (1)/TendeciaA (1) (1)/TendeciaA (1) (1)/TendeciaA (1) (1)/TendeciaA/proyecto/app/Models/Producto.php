<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Producto extends Model
{
    use HasFactory;

    // Especificamos la tabla porque el plural en inglés de Producto sería 'productos', 
    // pero es mejor dejarlo explícito como lo tienes.
    protected $table = 'productos';
    protected $primaryKey = 'id';

    // Estos campos deben coincidir exactamente con los que vimos en phpMyAdmin
    // (Captura de pantalla 2026-05-13 123755.png)
    protected $fillable = [
        'nombre',
        'precio_compra',
        'precio_venta',
        'descripcion',
        'stock',
        'stockMaximo',
        'imagen',
        'estado',
        'registradopor',
    ];

    /**
     * Relación con DetalleFactura (un producto puede estar en muchos detalles)
     */
    public function detallefacturas()
    {
        return $this->hasMany(DetalleFactura::class, 'producto_id');
    }

    /**
     * Relación con el usuario que lo registró (opcional pero profesional)
     * Asumiendo que 'registradopor' guarda el ID del usuario.
     */
    public function usuario()
    {
        return $this->belongsTo(User::class, 'registradopor');
    }
}