<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\ServicePricingWorksheetModel as BaseServicePricingWorksheetModel;

class ServicePricingWorksheetModel extends BaseServicePricingWorksheetModel
{
	protected $fillable = [
		'jobid',
		'latitude',
		'longitude',
		'address',
		'count',
		'latitude_hex',
		'longitude_hex',
		'type_app',
		'type_job',
		'email_confirm'
	];
}
