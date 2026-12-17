<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrestamoEntrada extends Model
{
    protected $table = 'prestamo_entrada';

    protected $primaryKey = 'id_prestamoentrada';

    public $incrementing = false;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'id_prestamoentrada',
        'id_prestamosalida',
        'id_area',
        'id_pers_devuelve_exp',
        'id_personal_archivo',
        'dtFechaentrada',
        'thoraentrada',
        'cantidadexped',
        'statuseliminar',
    ];

    public function prestamoSalida(): BelongsTo
    {
        return $this->belongsTo(PrestamoSalida::class, 'id_prestamosalida', 'id_prestamosalida');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'id_area');
    }

    public function personalDevuelve(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pers_devuelve_exp');
    }

    public function personalArchivo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_personal_archivo');
    }
}
