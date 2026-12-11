<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Colaborador
 * 
 * @property int $ID_COLABORADOR
 * @property string $NOMBRE
 * @property string $APELLIDO
 * @property string|null $TELEFONO
 * @property string $CORREO
 * @property string|null $CARGO
 * @property string|null $AREA
 * @property string $ESTADO
 * @property Carbon|null $FECHA_INGRESO
 * 
 * @property Collection|AsignacionEquipo[] $asignacion_equipos
 * @property Collection|Equipos[] $equipos
 * @property Collection|Incidencia[] $incidencias
 * @property Collection|LicenciasSoftware[] $licencias_software
 *
 * @package App\Models
 */
class Colaborador extends Model
{
	protected $table = 'colaborador';
	protected $primaryKey = 'ID_COLABORADOR';
	public $timestamps = false;

	protected $casts = [
		'FECHA_INGRESO' => 'datetime'
	];

	protected $fillable = [
		'NOMBRE',
		'APELLIDO',
		'TELEFONO',
		'CORREO',
		'CARGO',
		'AREA',
		'ESTADO',
		'FECHA_INGRESO'
	];

	public function asignacion_equipos()
	{
		return $this->hasMany(AsignacionEquipo::class, 'COLABORADOR_ID');
	}

	public function equipos()
	{
		return $this->hasMany(Equipos::class, 'ID_COLABORADOR');
	}

	public function incidencias()
	{
		return $this->hasMany(Incidencia::class, 'ID_COLABORADOR');
	}

	public function licencias_software()
	{
		return $this->hasMany(LicenciasSoftware::class, 'ID_COLABORADOR');
	}
}
