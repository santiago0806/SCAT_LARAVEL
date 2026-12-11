<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Mantenimiento
 * 
 * @property int $ID_MANTENIMIENTO
 * @property int $ID_EQUIPOS
 * @property string $TIPO
 * @property string $ESTADO
 * @property Carbon $FECHA_MANTENIMINETO
 * @property Carbon|null $PROXIMO_MANTENIMIENTO
 * @property string|null $OBSERVACIONES
 * 
 * @property Equipos $equipo
 *
 * @package App\Models
 */
class Mantenimiento extends Model
{
	protected $table = 'mantenimiento';
	protected $primaryKey = 'ID_MANTENIMIENTO';
	public $timestamps = false;

	protected $casts = [
		'ID_EQUIPOS' => 'int',
		'FECHA_MANTENIMIENTO' => 'datetime',
		'PROXIMO_MANTENIMIENTO' => 'datetime'
	];

	protected $fillable = [
		'ID_EQUIPOS',
		'TIPO',
		'ESTADO',
		'FECHA_MANTENIMIENTO',
		'PROXIMO_MANTENIMIENTO',
		'OBSERVACIONES'
	];

	public function equipo()
	{
		return $this->belongsTo(Equipos::class, 'ID_EQUIPOS');
	}
}
