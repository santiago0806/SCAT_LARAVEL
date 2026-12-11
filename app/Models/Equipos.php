<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Equipo
 * 
 * @property int $ID_EQUIPOS
 * @property string|null $COMPUTADOR
 * @property string|null $SERIAL
 * @property string|null $MONITORES_ADICIONALES
 * @property string|null $TECLADOS
 * @property string|null $MOUSE
 * @property string|null $CAMARA_WEB
 * @property string|null $TELEFONO_CORPORATIVO
 * @property int|null $ID_COLABORADOR
 * @property string|null $CELULAR_CORPORATIVO
 * @property int|null $ID_PROVEEDOR
 * @property int|null $ID_ESTADO
 * 
 * @property Colaborador|null $colaborador
 * @property SistemasDeEstado|null $sistemas_de_estado
 * @property Proveedores|null $proveedore
 * @property Collection|AsignacionEquipo[] $asignacion_equipos
 * @property Collection|Incidencia[] $incidencias
 * @property Collection|LicenciasSoftware[] $licencias_software
 * @property Collection|Mantenimiento[] $mantenimientos
 *
 * @package App\Models
 */
class Equipos extends Model
{
	protected $table = 'equipos';
	protected $primaryKey = 'ID_EQUIPOS';
	public $timestamps = false;

	protected $casts = [
		'ID_COLABORADOR' => 'int',
		'ID_PROVEEDOR' => 'int',
		'ID_ESTADO' => 'int'
	];

	protected $fillable = [
		'COMPUTADOR',
		'SERIAL',
		'MONITORES_ADICIONALES',
		'TECLADOS',
		'MOUSE',
		'CAMARA_WEB',
		'TELEFONO_CORPORATIVO',
		'ID_COLABORADOR',
		'CELULAR_CORPORATIVO',
		'ID_PROVEEDOR',
		'ID_ESTADO'
	];

	public function colaborador()
	{
		return $this->belongsTo(Colaborador::class, 'ID_COLABORADOR');
	}

	public function sistemas_de_estado()
	{
		return $this->belongsTo(SistemasDeEstado::class, 'ID_ESTADO');
	}

	public function proveedore()
	{
		return $this->belongsTo(Proveedores::class, 'ID_PROVEEDOR');
	}

	public function asignacion_equipos()
	{
		return $this->hasMany(AsignacionEquipo::class, 'EQUIPO_ID');
	}

	public function incidencias()
	{
		return $this->hasMany(Incidencia::class, 'ID_EQUIPOS');
	}

	public function licencias_software()
	{
		return $this->hasMany(LicenciasSoftware::class, 'ID_EQUIPOS');
	}

	public function mantenimientos()
	{
		return $this->hasMany(Mantenimiento::class, 'ID_EQUIPOS');
	}
}
