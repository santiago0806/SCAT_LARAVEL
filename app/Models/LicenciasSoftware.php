<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class LicenciasSoftware
 * 
 * @property int $ID_LICENCIA
 * @property string $NOMBRE_SOFTWARE
 * @property string|null $TIPO_LICENCIA
 * @property Carbon|null $FECHA_ADQUISICION
 * @property Carbon|null $FECHA_VENCIMIENTO
 * @property string $ESTADO
 * @property int|null $ID_EQUIPO
 * @property int|null $ID_COLABORADOR
 * @property string|null $OBSERVACIONES
 * 
 * @property Colaborador|null $colaborador
 * @property Equipos|null $equipo
 *
 * @package App\Models
 */
class LicenciasSoftware extends Model
{
	protected $table = 'licencias_software';
	protected $primaryKey = 'ID_LICENCIA';
	public $timestamps = false;

	protected $casts = [
		'FECHA_ADQUISICION' => 'datetime',
		'FECHA_VENCIMIENTO' => 'datetime',
		'ID_EQUIPO' => 'int',
		'ID_COLABORADOR' => 'int'
	];

	protected $fillable = [
		'NOMBRE_SOFTWARE',
		'TIPO_LICENCIA',
		'FECHA_ADQUISICION',
		'FECHA_VENCIMIENTO',
		'ESTADO',
		'ID_EQUIPO',
		'ID_COLABORADOR',
		'OBSERVACIONES'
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
