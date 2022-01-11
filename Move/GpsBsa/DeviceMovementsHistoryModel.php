<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\DeviceMovementsHistoryModel as BaseDeviceMovementsHistoryModel;

class DeviceMovementsHistoryModel extends BaseDeviceMovementsHistoryModel
{
	protected $fillable = [
		'truck_code',
		'truck_status',
		'command_status_map',
		'date',
		'num_guia',
		'plant_code',
		'work_address'
	];
}
