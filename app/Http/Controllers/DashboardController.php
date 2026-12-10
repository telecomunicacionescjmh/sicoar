<?php

namespace App\Http\Controllers;

use App\Models\Producto;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProductos = Producto::count();

        $totalStock = Producto::sum('stock');

        $valorInventario = Producto::selectRaw(
            'COALESCE(SUM(precio * stock), 0) as total'
        )->value('total');

        $productosRecientes = Producto::latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProductos',
            'totalStock',
            'valorInventario',
            'productosRecientes'
        ));
    }
}