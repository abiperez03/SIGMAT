<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plantilla extends Model
{
    use HasFactory;

    protected $table = 'plantillas';

    public $timestamps = false; // Tu tabla usa fecha_creacion en lugar de created_at/updated_at

    protected $fillable = [
        'usuario_id',
        'nombre',
        'encabezado_url',
        'pie_url'
    ];

    // Relación con Usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}