<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrestamoSalida extends Model
{
    protected $table = 'prestamo_salida';

    protected $primaryKey = 'id_prestamosalida';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'id_prestamosalida',
        'id_area',
        'id_pers_solic_exp',
        'id_personal_archivo',
        'dtFechasalida',
        'thorasalida',
        'cantidadexped',
        'vchStatus',
        'statuseliminar',
    ];

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'id_area');
    }

    public function solicitante(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pers_solic_exp');
    }

    public function personalArchivo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_personal_archivo');
    }
}
