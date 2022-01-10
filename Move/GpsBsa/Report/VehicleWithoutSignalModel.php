<?php

namespace App\Models\Bsa\Move\GpsBsa\Report;

use App\Models\Bsa\Move\GpsBsa\Report\Base\VehicleWithoutSignalModel as BaseVehicleWithoutSignalModel;

class VehicleWithoutSignalModel extends BaseVehicleWithoutSignalModel
{
	protected $fillable = [
		'tickets_id',
		'vehicles_id',
		'plants_id',
		'drivers_id',
		'rpm',
		'latitude',
		'longitude',
		'speed',
		'odometer',
		'horometer',
		'device_id',
		'device_time_local',
		'power_gps',
		'power_truck',
		'transmit',
		'failure',
		'transmit_5min'
	];
}
