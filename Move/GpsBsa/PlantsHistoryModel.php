<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\PlantsHistoryModel as BasePlantsHistoryModel;

class PlantsHistoryModel extends BasePlantsHistoryModel
{
	protected $fillable = [
		'plant_code',
		'addr_line_1',
		'name',
		'short_name',
		'addr_postcd',
		'description',
		'plants_id',
		'plants_zones_id',
		'plants_geofences_id',
		'tkting_dev_type'
	];
}
