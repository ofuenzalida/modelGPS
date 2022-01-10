<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\MobileAppLoginsFuelModel as BaseMobileAppLoginsFuelModel;

class MobileAppLoginsFuelModel extends BaseMobileAppLoginsFuelModel
{
	protected $fillable = [
		'login_date',
		'latitude',
		'longitude',
		'state',
		'mixers_type_id',
		'name_mixer',
		'record_type'
	];
}
