<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Area;
use App\Models\General;
use App\Models\Nivel_permiso;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->query('buscar');

        $usuarios = User::orderBy('nombre', 'asc')            
            ->when($buscar, function ($query, $buscar) {
                $query->where('nombre', 'like', "%{$buscar}%");
            })
            ->where('borrado', '0')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.usuarios.index', compact('usuarios', 'buscar'));
    }

    // Mostrar el formulario de creación.
    public function create()
    {
        // llamar una funcion desde el modelo General, Cargar permisos del usuario, en el menu de index
      $mostrarpermisospersonal = General::permiso(); 

        $areas = Area::orderBy('nombre_area', 'asc')->where('borrado',0)->get();
        $nivel_permisos = Nivel_permiso::orderBy('nivelpermiso', 'asc')->where('borrado',0)->get();
        
        $mostrarpermisos= DB::table('mostrapermisos')
        ->select('nombre_area as nombrearea','mostrapermisos.id_catalogo as idcatalogo','nombrecatalogo','mostrapermisos.id_permisos as idpermiso','nombrepermiso')
        ->join('catalogos', 'mostrapermisos.id_catalogo', '=', 'catalogos.id')
        ->join('permisos', 'mostrapermisos.id_permisos', '=', 'permisos.id')
        ->join('areas', 'catalogos.id_area', '=', 'areas.id')
        ->where('mostrapermisos.borrado', '0')        
        ->orderby('nombre_area','ASC')
        ->orderby('mostrapermisos.id_catalogo','ASC')
        ->orderby('mostrapermisos.id_permisos','ASC')
        ->get();
       
        

        return view('admin.usuarios.registro', compact('areas', 'nivel_permisos','mostrarpermisos','mostrarpermisospersonal'));
    }

    public function store(Request $request)
    {
        $registro = new User();
        $registro->nombre = strtoupper(trim($request->input('nombre')));
        $registro->apaterno = strtoupper(trim($request->input('apaterno')));
        $registro->amaterno = strtoupper(trim($request->input('amaterno')));
        $registro->usuario = strtoupper(trim($request->input('usuario')));
        $registro->email = trim($request->input('email'));
        $registro->password = trim($request->input('password'));
        $registro->area_id = trim($request->input('area_id'));
        $registro->nivel_permiso_id = trim($request->input('nivel_permiso_id'));
        $registro->vstatus = trim($request->input('vstatus'));
        $registro->borrado = 0;
        $registro->save();

        return redirect()->route('usuarios.index')->with('success', 'Usuario registrado correctamente.');
    }

    // Mostrar el formulario de edición.
    public function edit(User $user)
    {
        $areas = Area::orderBy('nombre_area', 'asc')->where('borrado',0)->get();
        $nivel_permisos = Nivel_permiso::orderBy('nivelpermiso', 'asc')->where('borrado',0)->get();
        
        return view('admin.usuarios.editar', compact('user', 'areas', 'nivel_permisos'));
    }

    // Actualizar un expediente existente.
    public function update(Request $request, User $user)
    {
        $registro = User::find($user->id);
        $registro->nombre = strtoupper(trim($request->input('nombre')));
        $registro->apaterno = strtoupper(trim($request->input('apaterno')));
        $registro->amaterno = strtoupper(trim($request->input('amaterno')));
        $registro->usuario = strtoupper(trim($request->input('usuario')));
        $registro->email = trim($request->input('email'));
        if(trim($request->input('password')) != ""){
            $registro->password = trim($request->input('password'));
        }
        $registro->area_id = trim($request->input('area_id'));
        $registro->nivel_permiso_id = trim($request->input('nivel_permiso_id'));
        $registro->vstatus = trim($request->input('vstatus'));
        $registro->save();

        //VALIDAR QUE CUANDO SE PRESTE EL EXPEDIENTE NO MODIFIQUE EL ESTADO DEL EXPEDIENTE, SOLO SE PUEDE MODIFICAR EL ESTADO CUANDO SE HAGA UN MOVIMIENTO DE DEVOLUCION DEL EXPEDIENTE.

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    // Eliminar un expediente.
    public function eliminar($id)
    {
        $registro = User::findOrFail($id);
        $registro->borrado = '1';
        $registro->save();


        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }




    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $datos = $request->validate([
            'role' => ['required', 'in:user,admin'],
        ]);

        $nuevoRol = $datos['role'];

        // No permitir que el administrador se quite su propio rol.
        if (
            $request->user()->is($user) &&
            $nuevoRol !== 'admin'
        ) {
            return back()->with(
                'error',
                'No puedes quitarte tu propio rol de administrador.'
            );
        }

        // No permitir eliminar al último administrador.
        if (
            $user->role === 'admin' &&
            $nuevoRol !== 'admin' &&
            User::where('role', 'admin')->count() <= 1
        ) {
            return back()->with(
                'error',
                'Debe existir al menos un administrador en el sistema.'
            );
        }

        $user->role = $nuevoRol;
        $user->save();

        return back()->with(
            'success',
            'El rol de '.$user->name.' se actualizó correctamente.'
        );
    }


}
