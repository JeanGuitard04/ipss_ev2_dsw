<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Modelo Proyecto para interactuar con la tabla 'proyectos'
class Proyecto extends Model
{
    // Nombre de la tabla asociada
    protected $table = 'proyectos';

    // Campos que pueden ser asignados masivamente
    protected $fillable = [
        'name',           // Nombre del proyecto
        'descripcion',    // Descripción del proyecto
        'fecha_inicio',   // Fecha de inicio
        'estado',         // Estado del proyecto
        'responsable',    // Responsable del proyecto
        'monto',          // Monto asignado
        'last_used_at',   // Última vez usado (si aplica)
    ];
}
