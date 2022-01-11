<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\JobsXPlantModel as BaseJobsXPlantModel;

class JobsXPlantModel extends BaseJobsXPlantModel
{
	protected $fillable = [
		'plants_id',
		'jobs_id'
	];
}
