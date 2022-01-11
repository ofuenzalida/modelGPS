<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\PlantModel as BasePlantModel;

class PlantModel extends BasePlantModel
{
	protected $fillable = [
		'plant_code',
		'addr_line_1',
		'name',
		'short_name',
		'addr_postcd',
		'plants_zones_id',
		'plants_geofences_id',
		'tkting_dev_type',
		'latitude',
		'longitude',
		'address'
	];
}
