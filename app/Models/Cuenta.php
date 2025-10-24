<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cuenta extends Model
{
    protected $table = 'cuentas';
    protected $fillable = [
        'usuario_id',
        'foto_perfil_url',
        'firma_url',
        'modificar_firma',
        'area_id'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }
}
