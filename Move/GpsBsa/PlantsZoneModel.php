<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\PlantsZoneModel as BasePlantsZoneModel;

class PlantsZoneModel extends BasePlantsZoneModel
{
	protected $fillable = [
		'name',
		'description'
	];
}
