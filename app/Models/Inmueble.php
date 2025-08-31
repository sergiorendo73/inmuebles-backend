<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inmueble extends Model
{
    use HasFactory;

    protected $fillable = [
        'ciudad',
        'habitaciones',
        'banos',
        'tipo_consignacion',
        'valor_arriendo',
        'valor_venta',
		'piscina',
		'ascensor',
		'parqueadero',
    ];

    public function imagenes()
    {
        return $this->hasMany(Imagen::class);
    }
}