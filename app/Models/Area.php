<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $table = 'areas';
    protected $fillable = ['nombre', 'descripcion'];

    public function cuentas()
    {
        return $this->hasMany(Cuenta::class, 'area_id');
    }
}
