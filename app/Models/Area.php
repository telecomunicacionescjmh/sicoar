<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = [
        'nombre_area',
        'borrado',
    ];
    // hasMany 1:N
    public function usuario()
    {
    	return $this->hasMany('app\Models\User');
    }
}
