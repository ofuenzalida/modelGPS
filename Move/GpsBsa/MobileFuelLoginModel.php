<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\MobileFuelLoginModel as BaseMobileFuelLoginModel;

class MobileFuelLoginModel extends BaseMobileFuelLoginModel
{
	protected $fillable = [
		'login_date',
		'fuel_detail_begin',
		'fuel_detail_exit',
		'guards_id'
	];
}
