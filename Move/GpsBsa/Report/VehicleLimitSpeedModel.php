<?php

namespace App\Models\Bsa\Move\GpsBsa\Report;

use App\Models\Bsa\Move\GpsBsa\Report\Base\VehicleLimitSpeedModel as BaseVehicleLimitSpeedModel;

class VehicleLimitSpeedModel extends BaseVehicleLimitSpeedModel
{
	protected $fillable = [
		'tickets_id',
		'vehicles_id',
		'plants_id',
		'drivers_id',
		'state',
		'rpm',
		'latitude',
		'longitude',
		'speed',
		'course',
		'odometer',
		'horometer',
		'assgn_plant_code',
		'device_id',
		'device_time_local',
		'device_time',
		'power_gps',
		'power_truck'
	];
}
