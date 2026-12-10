<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expediente extends Model
{
    protected $fillable = [
        'vchNo_expediente','vchNombre','vchApaterno','vchAmaterno','vchnombrecompleto','dtfechaingresoarchivo','intId_pers_ingre_exp','intId_pers_status','dtfechastatus','vchestado',
        'intstatuseliminar','intnoexpediente','intaniodelexpediente','intstatusdeexpediente','fechadecambiostatusexp','fechadecierreexpediente','nombrepers_cierreexpediente',
        'observacionesdecierreexp','borrado',
    ];
}
