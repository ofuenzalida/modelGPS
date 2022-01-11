<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\PlantsGeofencesAlertModel as BasePlantsGeofencesAlertModel;

class PlantsGeofencesAlertModel extends BasePlantsGeofencesAlertModel
{
	protected $fillable = [
		'active',
		'name',
		'sound',
		'push',
		'mail',
		'mail_input',
		'webhook',
		'webhook_input',
		'plants_geofences_id',
		'alerts_type_id'
	];
}
