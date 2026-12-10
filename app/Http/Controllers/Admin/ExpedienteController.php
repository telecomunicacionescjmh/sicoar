<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expediente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpedienteController extends Controller
{
    // Mostrar expedientes con paginación y búsqueda.
    public function index(Request $request)
    {        
        $vchNo_expediente = $request->query('vchNo_expediente');
        $vchNombre = $request->query('vchNombre');
        $vchApaterno = $request->query('vchApaterno');
        $vchAmaterno = $request->query('vchAmaterno');

        $expedientes = Expediente::select('expedientes.id as id', 'vchNo_expediente', 'vchNombre','vchApaterno','vchAmaterno','vchnombrecompleto','dtfechaingresoarchivo',
            'intId_pers_ingre_exp','peringrexp.nombre as nombre_ingresador','peringrexp.apaterno as apaterno_ingresador','peringrexp.amaterno as amaterno_ingresador',
            'intId_pers_status','perquientieneexp.nombre as nombre_perquientieneexp','perquientieneexp.apaterno as apaterno_perquientieneexp','perquientieneexp.amaterno as amaterno_perquientieneexp',
            'dtfechastatus','vchestado','intstatuseliminar','intnoexpediente','intaniodelexpediente','intstatusdeexpediente','fechadecambiostatusexp','fechadecierreexpediente',
            'nombrepers_cierreexpediente','observacionesdecierreexp','vchNombre_statusexp')
            ->join('estatusexpedientes', 'expedientes.intstatusdeexpediente', '=', 'estatusexpedientes.id')
            ->join('users as peringrexp', 'expedientes.intId_pers_ingre_exp', '=', 'peringrexp.id')
            ->join('users as perquientieneexp', 'expedientes.intId_pers_status', '=', 'perquientieneexp.id')            
            ->when($vchNo_expediente, function ($query, $vchNo_expediente) {
                $query->where('vchNo_expediente', 'LIKE', "%{$vchNo_expediente}%");
            })
            ->when($vchNombre, function ($query, $vchNombre) {
                $query->where('vchNombre', 'LIKE', "%{$vchNombre}%");
            })
            ->when($vchApaterno, function ($query, $vchApaterno) {
                $query->where('vchApaterno', 'LIKE', "%{$vchApaterno}%");
            })
            ->when($vchAmaterno, function ($query, $vchAmaterno) {
                $query->where('vchAmaterno', 'LIKE', "%{$vchAmaterno}%");
            })
            ->where('intstatuseliminar', '0')
            ->orderByDesc('expedientes.id')
            ->paginate(10)
        ->withQueryString();

        return view('admin.expediente.index', compact('expedientes', 'vchNo_expediente', 'vchNombre', 'vchApaterno', 'vchAmaterno'));
    }

    // Mostrar los detalles de un expediente.
    public function show($expediente)
    {
        $expediente = Expediente::select('expedientes.id as id','vchNo_expediente','vchNombre','vchApaterno','vchAmaterno','dtfechaingresoarchivo','vchestado',
        'fechadecierreexpediente','vchNombre_statusexp','nombrepers_cierreexpediente',
        'peringrexp.nombre as nombre_ingresador','peringrexp.apaterno as apaterno_ingresador','peringrexp.amaterno as amaterno_ingresador','expedientes.created_at as created_at',
        'perquientieneexp.nombre as nombre_perquientieneexp','perquientieneexp.apaterno as apaterno_perquientieneexp','perquientieneexp.amaterno as amaterno_perquientieneexp','dtfechastatus')
        ->join('estatusexpedientes', 'expedientes.intstatusdeexpediente', '=', 'estatusexpedientes.id')
        ->join('users as peringrexp', 'expedientes.intId_pers_ingre_exp', '=', 'peringrexp.id')
        ->join('users as perquientieneexp', 'expedientes.intId_pers_status', '=', 'perquientieneexp.id')
        ->where('expedientes.id', $expediente)->first();        
        
        return view('admin.expediente.mostrar', compact('expediente'));
    }

    // Mostrar el formulario de creación.
    public function create()
    {
        return view('admin.expediente.registro');
    }

    // Guardar un expediente nuevo.
    public function store(Request $request)
    {
        $datos = $request->validate([
            'vchNo_expediente' => 'required|string|max:150',
        ]);
        $idpersonal =Auth::user()->id;

        $anioexpediente = "0";
        $numdeexpediente = "0";

        $posicion_coincidencia = strpos(trim($request->input('vchNo_expediente')), "-"); 
        //se puede hacer la comparacion con 'false' o 'true' y los comparadores '===' o '!=='
        if ($posicion_coincidencia !== true)
        {
            if(trim($request->input('vchNo_expediente')) != "")
            {
            $ArrayFecha =explode('-',trim($request->input('vchNo_expediente')));
                $numdeexpediente = $ArrayFecha[0];
                $anioexpediente = $ArrayFecha[1];
            }
        }

        $registro = new Expediente;
        $registro->vchNo_expediente = strtoupper(trim($request->input('vchNo_expediente')));
        $registro->vchNombre = strtoupper(trim($request->input('vchNombre')));
        $registro->vchApaterno = strtoupper(trim($request->input('vchApaterno')));
        $registro->vchAmaterno = strtoupper(trim($request->input('vchAmaterno')));
        $registro->vchnombrecompleto = strtoupper(trim($request->input('vchNombre') . ' ' . $request->input('vchApaterno') . ' ' . $request->input('vchAmaterno')));
        $registro->dtfechaingresoarchivo = trim($request->input('dtfechaingresoarchivo'));
        $registro->intId_pers_ingre_exp = $idpersonal;
        $registro->intId_pers_status = $idpersonal;
        $registro->dtfechastatus = trim($request->input('dtfechaingresoarchivo'));
        $registro->vchestado = trim($request->input('vchestado'));
        $registro->intstatuseliminar = '0';
        $registro->intnoexpediente = $numdeexpediente;
        $registro->intaniodelexpediente = $anioexpediente;
        $registro->intstatusdeexpediente = 1;      
        $registro->save();

        return redirect()->route('expedientes.index')->with('success', 'Expediente registrado correctamente.');
    }

    

    // Mostrar el formulario de edición.
    public function edit(Expediente $expediente)
    {
        return view('admin.expediente.editar', compact('expediente'));
    }

    // Actualizar un expediente existente.
    public function update(Request $request, Expediente $expediente)
    {
        $datos = $request->validate([
            'vchNo_expediente' => 'required|string|max:150',
        ]);

        $idpersonal =Auth::user()->id;

        $anioexpediente = "0";
        $numdeexpediente = "0";

        $posicion_coincidencia = strpos(trim($request->input('vchNo_expediente')), "-"); 
        //se puede hacer la comparacion con 'false' o 'true' y los comparadores '===' o '!=='
        if ($posicion_coincidencia !== true)
        {
            if(trim($request->input('vchNo_expediente')) != "")
            {
            $ArrayFecha =explode('-',trim($request->input('vchNo_expediente')));
                $numdeexpediente = $ArrayFecha[0];
                $anioexpediente = $ArrayFecha[1];
            }
        }

        $registro = Expediente::find($expediente->id);
        $registro->vchNo_expediente = strtoupper(trim($request->input('vchNo_expediente')));
        $registro->vchNombre = strtoupper(trim($request->input('vchNombre')));
        $registro->vchApaterno = strtoupper(trim($request->input('vchApaterno')));
        $registro->vchAmaterno = strtoupper(trim($request->input('vchAmaterno')));
        $registro->vchnombrecompleto = strtoupper(trim($request->input('vchNombre') . ' ' . $request->input('vchApaterno') . ' ' . $request->input('vchAmaterno')));
        $registro->dtfechaingresoarchivo = trim($request->input('dtfechaingresoarchivo'));
        $registro->vchestado = trim($request->input('vchestado'));
        $registro->intnoexpediente = $numdeexpediente;
        $registro->intaniodelexpediente = $anioexpediente;       
        $registro->save();

        //VALIDAR QUE CUANDO SE PRESTE EL EXPEDIENTE NO MODIFIQUE EL ESTADO DEL EXPEDIENTE, SOLO SE PUEDE MODIFICAR EL ESTADO CUANDO SE HAGA UN MOVIMIENTO DE DEVOLUCION DEL EXPEDIENTE.

        return redirect()->route('expedientes.index')->with('success', 'Expediente actualizado correctamente.');
    }

    // Eliminar un expediente.
    public function eliminar( $expediente)
    {
        $expediente = Expediente::findOrFail($expediente);
        $expediente->intstatuseliminar = '1';
        $expediente->save();


        return redirect()->route('expedientes.index')->with('success', 'Expediente eliminado correctamente.');
    }
}
