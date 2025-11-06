<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuenta extends Model
{
    use HasFactory;

    protected $table = 'cuentas';

    protected $fillable = [
        'usuario_id',
        'foto_perfil_url',
        'firma_url',
        'modificar_firma',
        'area_id'
    ];

    public $timestamps = false;

    // Relación con Usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    // Relación con Area
    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }
}