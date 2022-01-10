<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\PlantsFeatureModel as BasePlantsFeatureModel;

class PlantsFeatureModel extends BasePlantsFeatureModel
{
	protected $fillable = [
		'plants_id',
		'ticket_radius',
		'ticket_divider',
		'job_radius',
		'job_colour',
		'job_colour_pumping'
	];
}
