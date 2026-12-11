<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SistemasDeEstado
 * 
 * @property int $ID_SISTEMAS_DE_ESTADO
 * @property string $ESTADO
 * @property string|null $DESCRIPCION
 * @property int|null $ID_EQUIPOS
 * 
 * @property Collection|Equipo[] $equipos
 *
 * @package App\Models
 */
class SistemasDeEstado extends Model
{
	protected $table = 'sistemas_de_estado';
	protected $primaryKey = 'ID_SISTEMAS_DE_ESTADO';
	public $timestamps = false;

	protected $casts = [
		'ID_EQUIPOS' => 'int'
	];

	protected $fillable = [
		'ESTADO',
		'DESCRIPCION',
		'ID_EQUIPOS'
	];

	public function equipos()
	{
		return $this->hasMany(Equipo::class, 'ID_ESTADO');
	}
}
