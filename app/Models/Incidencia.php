<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Incidencia
 * 
 * @property int $ID_INCIDENCIAS
 * @property int|null $ID_COLABORADOR
 * @property int|null $ID_EQUIPO
 * @property string|null $DESCRIPCION
 * @property string|null $FALLA
 * @property Carbon $FECHA
 * @property Carbon|null $FECHA_SOLUCION
 * @property string|null $SOLUCION
 * @property string|null $PRIORIDAD
 * @property string $ESTADO
 * 
 * @property Colaborador|null $colaborador
 * @property Equipos|null $equipo
 *
 * @package App\Models
 */
class Incidencia extends Model
{
	protected $table = 'incidencias';
	protected $primaryKey = 'ID_INCIDENCIAS';
	public $timestamps = false;

	protected $casts = [
		'ID_COLABORADOR' => 'int',
		'ID_EQUIPO' => 'int',
		'FECHA' => 'datetime',
		'FECHA_SOLUCION' => 'datetime'
	];

	protected $fillable = [
		'ID_COLABORADOR',
		'ID_EQUIPO',
		'DESCRIPCION',
		'FALLA',
		'FECHA',
		'FECHA_SOLUCION',
		'SOLUCION',
		'PRIORIDAD',
		'ESTADO'
	];

	public function colaborador()
	{
		return $this->belongsTo(Colaborador::class, 'ID_COLABORADOR');
	}

	public function equipo()
	{
		return $this->belongsTo(Equipos::class, 'ID_EQUIPO');
	}
}
