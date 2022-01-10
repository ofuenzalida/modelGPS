<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\DevicesHasAlertModel as BaseDevicesHasAlertModel;

class DevicesHasAlertModel extends BaseDevicesHasAlertModel
{
	protected $fillable = [
		'devices_id',
		'alerts_id'
	];
}
