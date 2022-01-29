<?php

namespace App\Models\Bsa\MariaDb\Traccar;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DevicesFakeModel
 * 
 * @property string $uniqueId
 *
 * @package App\Models\Bsa\MariaDb\Traccar
 */
class DevicesFakeModel extends Model
{
	protected $connection = 'mysql_bsa_traccar';
	protected $table = 'devices_fake';
	public $incrementing = false;
	public $timestamps = false;

	protected $fillable = [
		'uniqueId'
	];
}
