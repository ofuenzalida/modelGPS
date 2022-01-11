<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\MobileFuelPumpModel as BaseMobileFuelPumpModel;

class MobileFuelPumpModel extends BaseMobileFuelPumpModel
{
	protected $fillable = [
		'pump_number',
		'pump_lts',
		'vehicle_odo',
		'vehicle_hor',
		'guide_number',
		'other_vehicles',
		'vehicles_id',
		'guards_id'
	];
}
