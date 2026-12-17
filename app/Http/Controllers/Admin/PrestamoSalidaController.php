<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PrestamoSalidaController extends Controller
{
    public function index(): View
    {
        $areas = Area::orderBy('nombre_area', 'asc')
            ->where('borrado', 0)
            ->get();

        return view('admin.control-expedientes.salida', compact('areas'));
    }

    public function solicitantes(int $area): JsonResponse
    {
        $solicitantes = User::where('area_id', $area)
            ->where('borrado', 0)
            ->orderBy('nombre', 'asc')
            ->get(['id', 'nombre', 'apaterno', 'amaterno']);

        return response()->json($solicitantes);
    }
}
