<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\SimcardModel as BaseSimcardModel;

class SimcardModel extends BaseSimcardModel
{
	protected $fillable = [
		'serie',
		'phone',
		'pin',
		'puk',
		'sku',
		'type',
		'devices_id',
		'company_phone_id',
		'imei'
	];
}
