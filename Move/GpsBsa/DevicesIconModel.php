<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\DevicesIconModel as BaseDevicesIconModel;

class DevicesIconModel extends BaseDevicesIconModel
{
	protected $fillable = [
		'name',
		'type',
		'width',
		'heigth',
		'path'
	];
}
