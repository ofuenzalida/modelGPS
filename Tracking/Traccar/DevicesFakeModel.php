<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Bsa\Tracking\Traccar;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DevicesFakeModel
 * 
 * @property string $uniqueId
 *
 * @package App\Models\Bsa\Tracking\Traccar
 */
class DevicesFakeModel extends Model
{
	protected $connection = 'mysql_tracking_traccar';
	protected $table = 'devices_fake';
	public $incrementing = false;
	public $timestamps = false;

	protected $fillable = [
		'uniqueId'
	];
}
