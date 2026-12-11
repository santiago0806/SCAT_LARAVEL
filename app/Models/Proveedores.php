<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Proveedore
 * 
 * @property int $ID_PROVEEDORES
 * @property string|null $NOMBRE
 * @property string|null $DIRECCION
 * @property string|null $TELEFONO
 * @property string|null $EQUIPOS
 * @property string|null $Correo_Electronico
 * 
 * @property Collection|Equipos[] $equipos
 * @property Collection|Stock[] $stocks
 *
 * @package App\Models
 */
class Proveedores extends Model
{
	protected $table = 'proveedores';
	protected $primaryKey = 'ID_PROVEEDORES';
	public $timestamps = false;

	protected $fillable = [
		'NOMBRE',
		'DIRECCION',
		'TELEFONO',
		'EQUIPOS',
		'Correo_Electronico'
	];

	public function equipos()
	{
		return $this->hasMany(Equipos::class, 'ID_PROVEEDOR');
	}

	public function stocks()
	{
		return $this->hasMany(Stock::class, 'ID_PROVEEDORES');
	}
}
