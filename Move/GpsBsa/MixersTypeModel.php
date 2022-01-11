<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\MixersTypeModel as BaseMixersTypeModel;

class MixersTypeModel extends BaseMixersTypeModel
{
	protected $fillable = [
		'code',
		'description'
	];
}
