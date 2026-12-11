<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AsignacionEquipo
 * 
 * @property int $ID_ASIGNACION_EQUIPOS
 * @property int $EQUIPO_ID
 * @property int $COLABORADOR_ID
 * @property Carbon $FECHA_ENTREGA
 * @property Carbon|null $FECHA_DEVOLUCION
 * @property string|null $OBSERVACIONES
 * 
 * @property Colaborador $colaborador
 * @property Equipo $equipo
 *
 * @package App\Models
 */
class AsignacionEquipo extends Model
{
	protected $table = 'asignacion_equipos';
	protected $primaryKey = 'ID_ASIGNACION_EQUIPOS';
	public $timestamps = false;

	protected $casts = [
		'EQUIPO_ID' => 'int',
		'COLABORADOR_ID' => 'int',
		'FECHA_ENTREGA' => 'datetime',
		'FECHA_DEVOLUCION' => 'datetime'
	];

	protected $fillable = [
		'EQUIPO_ID',
		'COLABORADOR_ID',
		'FECHA_ENTREGA',
		'FECHA_DEVOLUCION',
		'OBSERVACIONES'
	];

	public function colaborador()
	{
		return $this->belongsTo(Colaborador::class, 'COLABORADOR_ID');
	}

	public function equipo()
	{
		return $this->belongsTo(Equipo::class, 'EQUIPO_ID');
	}
}
