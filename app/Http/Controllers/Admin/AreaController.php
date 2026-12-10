<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use Illuminate\Http\Request;


class AreaController extends Controller
{
    
    // Mostrar áreas con paginación y búsqueda.
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');

        $areas = Area::query()
            ->when($buscar, function ($query, $buscar) {
                $query->where('nombre_area', 'like', "%{$buscar}%");
            })
            ->where('borrado', '0')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.area.index', compact('areas', 'buscar'));
    }

    // Mostrar los detalles de un área.
    public function show(Area $area)
    {
        return view('admin.area.mostrar', compact('area'));
    }

    // Mostrar el formulario de creación.
    public function create()
    {
        return view('admin.area.registro');
    }

    // Guardar un área nueva.
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre_area' => 'required|string|max:150',
        ]);

        Area::create($datos);

        return redirect()->route('areas.index')->with('success', 'Área registrada correctamente.');
    }

    

    // Mostrar el formulario de edición.
    public function edit(Area $area)
    {
        return view('admin.area.editar', compact('area'));
    }

    // Actualizar un área existente.
    public function update(Request $request, Area $area)
    {
        $datos = $request->validate([
            'nombre_area' => 'required|string|max:150',
        ]);

        $area->update($datos);

        return redirect()->route('areas.index')->with('success', 'Área actualizada correctamente.');
    }

    // Eliminar un área.
    public function eliminar( $area)
    {
        $area = Area::findOrFail($area);
        $area->borrado = '1';
        $area->save();


        return redirect()->route('areas.index')->with('success', 'Área eliminada correctamente.');
    }
}
