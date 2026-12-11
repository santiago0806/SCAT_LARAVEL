<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Role
 * 
 * @property int $ID_ROLES
 * @property string|null $NOMBRE
 * @property string|null $APELLIDO
 * @property string|null $DIRRECCION
 * @property string|null $TELEFONO
 * @property string|null $CARGO
 * 
 * @property Collection|Colaborador[] $colaboradors
 *
 * @package App\Models
 */
class Roles extends Model
{
	protected $table = 'roles';
	protected $primaryKey = 'ID_ROLES';
	public $timestamps = false;

	protected $fillable = [
		'NOMBRE',
		'APELLIDO',
		'DIRRECCION',
		'TELEFONO',
		'CARGO'
	];

	public function colaborador()
	{
		return $this->hasMany(Colaborador::class, 'ID_ROLES');
	}
}
