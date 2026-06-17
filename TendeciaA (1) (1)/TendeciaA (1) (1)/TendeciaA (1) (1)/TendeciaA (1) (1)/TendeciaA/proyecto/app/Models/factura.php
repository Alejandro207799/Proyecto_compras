<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Factura extends Model
{
    use HasFactory;

    protected $table = 'facturas';
    protected $primaryKey = 'id';

    protected $fillable = [
        'fecha',
        'proveedor_id',
        'tipopago',
        'saldopendiente',
        'total',
        'estado',
        'registradopor',
    ];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function detallefacturas()
    {
        return $this->hasMany(DetalleFactura::class, 'factura_id');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'factura_id');
    }
}