<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\JobModel as BaseJobModel;

class JobModel extends BaseJobModel
{
	protected $fillable = [
		'client',
		'job_name',
		'job_address',
		'branch_office',
		'created_at_bk',
		'job_number',
		'date',
		'rut_client',
		'job_address_empty',
		'job_name_empty',
		'counter_pumping',
		'counter_not_pumping',
		'name',
		'latitude',
		'longitude',
		'geofences_id',
		'polygon',
		'polygon_color',
		'polygon_color_border',
		'polygon_color_tag',
		'process_check_plant'
	];
}
