<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\DailyKeyModel as BaseDailyKeyModel;

class DailyKeyModel extends BaseDailyKeyModel
{
	protected $fillable = [
		'text',
		'createdAt',
		'updatedAt'
	];
}
