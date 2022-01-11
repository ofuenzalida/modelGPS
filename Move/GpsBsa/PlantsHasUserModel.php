<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\PlantsHasUserModel as BasePlantsHasUserModel;

class PlantsHasUserModel extends BasePlantsHasUserModel
{
	protected $fillable = [
		'plants_id',
		'users_id',
		'view_vehicle',
		'view_geofence'
	];
}
