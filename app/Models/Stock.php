<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Stock
 * 
 * @property int $ID_STOCK
 * @property int|null $ID_PROVEEDORES
 * @property string|null $EQUIPO
 * @property string|null $SERIAL_MODELO
 * @property string|null $DESCRIPCION_DE_EQUIPO
 * @property int $CANTIDAD
 * 
 * @property Proveedores|null $proveedore
 *
 * @package App\Models
 */
class Stock extends Model
{
	protected $table = 'stock';
	protected $primaryKey = 'ID_STOCK';
	public $timestamps = false;

	protected $casts = [
		'ID_PROVEEDORES' => 'int',
		'CANTIDAD' => 'int'
	];

	protected $fillable = [
		'ID_PROVEEDORES',
		'EQUIPO',
		'SERIAL_MODELO',
		'DESCRIPCION_DE_EQUIPO',
		'CANTIDAD'
	];

	public function proveedores()
	{
		return $this->belongsTo(Proveedores::class, 'ID_PROVEEDORES');
	}
}
