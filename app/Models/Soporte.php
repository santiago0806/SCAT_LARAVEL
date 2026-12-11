<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Soporte
 * 
 * @property int $ID_SOPORTE
 * @property int|null $ID_REPORTE
 * @property string|null $CASO_A_RESOLVER
 * 
 * @property Reporte|null $reporte
 *
 * @package App\Models
 */
class Soporte extends Model
{
	protected $table = 'soporte';
	protected $primaryKey = 'ID_SOPORTE';
	public $timestamps = false;

	protected $casts = [
		'ID_REPORTE' => 'int'
	];

	protected $fillable = [
		'ID_REPORTE',
		'CASO_A_RESOLVER'
	];

	public function reporte()
	{
		return $this->belongsTo(Reporte::class, 'ID_REPORTE');
	}
}
