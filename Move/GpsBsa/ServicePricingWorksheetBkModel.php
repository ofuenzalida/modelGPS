<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\ServicePricingWorksheetBkModel as BaseServicePricingWorksheetBkModel;

class ServicePricingWorksheetBkModel extends BaseServicePricingWorksheetBkModel
{
	protected $fillable = [
		'jobid',
		'latitude',
		'longitude',
		'address',
		'pricing_worksheet_id',
		'latitude_hex',
		'longitude_hex',
		'type_app',
		'type_job',
		'email_confirm'
	];
}
