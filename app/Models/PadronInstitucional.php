<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PadronInstitucional extends Model
{
    protected $table = 'padron_institucional';
    
    protected $fillable = [
        'matricula',
        'curp',
        'nombre_completo',
        'correo_institucional',
        'carrera_id',
        'cuenta_activada',
    ];

    protected $casts = [
        'cuenta_activada' => 'boolean',
    ];

    public function carrera()
    {
        return $this->belongsTo(Carreras::class, 'carrera_id');
    }
}
