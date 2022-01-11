<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\MobileDailyKeyModel as BaseMobileDailyKeyModel;

class MobileDailyKeyModel extends BaseMobileDailyKeyModel
{
	protected $fillable = [
		'day',
		'key'
	];
}
