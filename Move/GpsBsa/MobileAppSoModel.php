<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\MobileAppSoModel as BaseMobileAppSoModel;

class MobileAppSoModel extends BaseMobileAppSoModel
{
	protected $fillable = [
		'vehicles_id',
		'plants_id',
		'drivers_id',
		'latitude',
		'longitude',
		'description'
	];
}
