<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Inmueble;
use App\Models\Imagen;

class InmuebleSeeder extends Seeder
{
    public function run(): void
    {
        // Crear un inmueble de ejemplo
        $inmueble1 = Inmueble::create([
            'ciudad' => 'Bogotá',
            'habitaciones' => 3,
            'banos' => 2,
            'tipo_consignacion' => 'venta',
            'valor_arriendo' => null,
            'valor_venta' => 350000000,
			'piscina' => true,
			'ascensor' => false,
			'parqueadero' => true,
        ]);

        Imagen::create([
            'inmueble_id' => $inmueble1->id,
            'url' => '/image/casa2.jpg',
        ]);
        Imagen::create([
            'inmueble_id' => $inmueble1->id,
            'url' => '/image/casa1.jpeg',
        ]);
		Imagen::create([
            'inmueble_id' => $inmueble1->id,
            'url' => '/image/casa3.jpg',
        ]);
		Imagen::create([
            'inmueble_id' => $inmueble1->id,
            'url' => '/image/casa4.jpg',
        ]);


        // Otro inmueble en otra ciudad
        $inmueble2 = Inmueble::create([
            'ciudad' => 'Medellín',
            'habitaciones' => 2,
            'banos' => 1,
            'tipo_consignacion' => 'arriendo',
            'valor_arriendo' => 1200000,
            'valor_venta' => null,
        'piscina' => false,
        'ascensor' => true,
        'parqueadero' => true,
        ]);

        Imagen::create([
            'inmueble_id' => $inmueble2->id,
            'url' => '/image/casa3.jpg',
        ]);



		// Crear un inmueble de ejemplo
        $inmueble3 = Inmueble::create([
            'ciudad' => 'Bogotá',
            'habitaciones' => 3,
            'banos' => 2,
            'tipo_consignacion' => 'venta',
            'valor_arriendo' => null,
            'valor_venta' => 350000000,
			'piscina' => true,
			'ascensor' => false,
			'parqueadero' => true,
        ]);

        Imagen::create([
            'inmueble_id' => $inmueble3->id,
            'url' => '/image/casa4.jpg',
        ]);
        Imagen::create([
            'inmueble_id' => $inmueble3->id,
            'url' => '/image/casa1.jpeg',
        ]);



        // Otro inmueble en otra ciudad
        $inmueble4 = Inmueble::create([
            'ciudad' => 'Medellín',
            'habitaciones' => 2,
            'banos' => 1,
            'tipo_consignacion' => 'arriendo',
            'valor_arriendo' => 1200000,
            'valor_venta' => null,
        'piscina' => false,
        'ascensor' => true,
        'parqueadero' => true,
        ]);

        Imagen::create([
            'inmueble_id' => $inmueble4->id,
            'url' => '/image/casa5.jpg',
        ]);
    }
}

