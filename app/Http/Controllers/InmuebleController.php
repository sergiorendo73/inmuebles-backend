<?php

namespace App\Http\Controllers;

use App\Models\Inmueble;
use Illuminate\Http\Request;

class InmuebleController extends Controller
{
    // Listar con filtros
    public function index(Request $request)
    {
        $query = Inmueble::query()->with('imagenes');

        if ($request->filled('ciudad')) {
            $query->where('ciudad', $request->ciudad);
        }

        if ($request->filled('valor_min') && $request->filled('valor_max')) {
            $query->whereBetween('valor_venta', [$request->valor_min, $request->valor_max]);
        }

        if ($request->filled('habitaciones')) {
            $habitaciones = explode(',', $request->habitaciones);
            $query->whereIn('habitaciones', $habitaciones);
        }

		if ($request->has('piscina')) {
			$query->where('piscina', $request->piscina);
		}

		if ($request->has('ascensor')) {
			$query->where('ascensor', $request->ascensor);
		}

		if ($request->has('parqueadero')) {
			$query->where('parqueadero', $request->parqueadero);
		}

        return response()->json($query->get());
    }

    // Ver detalle
    public function show($id)
    {
        $inmueble = Inmueble::with('imagenes')->findOrFail($id);
        return response()->json($inmueble);
    }

    // Crear
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ciudad' => 'required|string|max:100',
			'habitaciones' => 'required|integer|min:1',
			'banos' => 'required|integer|min:1',
			'tipo_consignacion' => 'required|in:arriendo,venta',
			'valor_arriendo' => 'nullable|numeric|min:0',
			'valor_venta' => 'nullable|numeric|min:0',
            'piscina' => 'boolean',
            'ascensor' => 'boolean',
            'parqueadero' => 'boolean',
        ]);

		// Crear datos básicos
        $inmueble = Inmueble::create($validated);

		// Subir imágenes si vienen
		if ($request->hasFile('imagenes')) {
			foreach ($request->file('imagenes') as $imagen) {
				$fileName = uniqid().'.'.$imagen->getClientOriginalExtension();
				$imagen->move(public_path('image'), $fileName);

				$inmueble->imagenes()->create([
					'url' => "/image/".$fileName,
				]);
			}
		}

        return response()->json([
			'success' => true,
			'data' => $inmueble,
			'message' => 'Inmueble creado correctamente'
		], 201);
    }

    // Editar
    public function update(Request $request, $id)
    {
        $inmueble = Inmueble::findOrFail($id);

		// Validación de los campos principales
        $validated = $request->validate([            
            'ciudad' => 'required|string|max:100',
			'habitaciones' => 'required|integer|min:1',
			'banos' => 'required|integer|min:1',
			'tipo_consignacion' => 'required|in:arriendo,venta',
			'valor_arriendo' => 'nullable|numeric|min:0',
			'valor_venta' => 'nullable|numeric|min:0',
            'piscina' => 'boolean',
            'ascensor' => 'boolean',
            'parqueadero' => 'boolean',
        ]);

		// Actualizar datos básicos
        $inmueble->update($validated);

		// Mantener solo imágenes existentes que vienen desde el frontend
		if ($request->has('imagenes_existentes')) {
			$idsMantener = json_decode($request->imagenes_existentes, true) ?? [];

			// Borrar imágenes que ya no están
			$inmueble->imagenes()->whereNotIn('id', $idsMantener)->delete();
		}

		// Subir nuevas imágenes
		if ($request->hasFile('imagenes')) {
			foreach ($request->file('imagenes') as $imagen) {
				$fileName = uniqid().'.'.$imagen->getClientOriginalExtension();
				$imagen->move(public_path('image'), $fileName);

				$inmueble->imagenes()->create([
					'url' => "/image/".$fileName, // ✅ URL accesible públicamente
				]);
			}
		}

        return response()->json([
			'success' => true,
			'data' => $inmueble->load('imagenes'),
			'message' => 'Inmueble actualizado correctamente'
		]);
    }

    // Eliminar
    public function destroy($id)
    {
        $inmueble = Inmueble::findOrFail($id);
        $inmueble->delete();

        return response()->json(null, 204);
    }
}
