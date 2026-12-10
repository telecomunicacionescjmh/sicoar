<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class General extends Model
{
    // MOSTRAR BARRA DE MENU DE LAS SUAREAS
    public static function permiso()
    {
      $idpersonal = Auth::user()->id;
      $mostrar = DB::table('privilegios')
        ->select('nombre_area as nombrecatalogo','rutamenu as ruta','areas.iconomenu as icono')
        ->join('catalogos', 'privilegios.id_catalogo', '=', 'catalogos.id')
        ->join('areas', 'catalogos.id_area', '=', 'areas.id')
        ->where('id_persona', $idpersonal)
        ->where('areas.borrado', 1)
        ->distinct()->get(['nombre_area']);
        
      return $mostrar;  
      
    }
    //VALIDACION DE PERMISOS DE TABLA INSERTAR, MODIFICAR, ELIMINAR, BUSCAR
    public static function validaciondepermisousuario($usuario, $tabla)
    {
      $mostrarvalpermiso = DB::table('privilegios')
        ->select('nombrecatalogo','privilegios.id_permisos as Clavepermiso','nombrepermiso','id_area')
        ->join('catalogos', 'privilegios.id_catalogo', '=', 'catalogos.id')
        ->join('permisos', 'privilegios.id_permisos', '=', 'permisos.id')
        ->where('id_persona', $usuario)
        ->where('ruta', $tabla)
        ->get();

        return $mostrarvalpermiso;  
    }

    // MOSTRAR MENU DE LOS SERVICIOS DE CADA AREA
    public static function mostrarmenuarea($idsubarea)
    {      
      $idpersonal = Auth::user()->id;      
      $mostrarmarea = DB::table('privilegios')
        ->select('nombrecatalogo','ruta','icono')
        ->join('catalogos', 'privilegios.id_catalogo', '=', 'catalogos.id')
        ->where('id_area', $idsubarea)
        ->where('mostrarmenu', 0)
        ->where('id_persona', $idpersonal)
        ->where('catalogos.borrado', 1)
        ->distinct()->get(['nombrecatalogo']);
        return $mostrarmarea;         
    }
}
