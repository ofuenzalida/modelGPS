<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\ServicePricingQuotationModel as BaseServicePricingQuotationModel;

class ServicePricingQuotationModel extends BaseServicePricingQuotationModel
{
	protected $fillable = [
		'jobid',
		'latitude',
		'longitude',
		'address',
		'count',
		'latitude_hex',
		'longitude_hex'
	];
}
