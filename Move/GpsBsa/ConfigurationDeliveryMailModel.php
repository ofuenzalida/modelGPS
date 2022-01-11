<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\ConfigurationDeliveryMailModel as BaseConfigurationDeliveryMailModel;

class ConfigurationDeliveryMailModel extends BaseConfigurationDeliveryMailModel
{
	protected $fillable = [
		'mails',
		'plants_id',
		'alert_type_mails_id'
	];
}
