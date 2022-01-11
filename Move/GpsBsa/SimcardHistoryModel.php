<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\SimcardHistoryModel as BaseSimcardHistoryModel;

class SimcardHistoryModel extends BaseSimcardHistoryModel
{
	protected $fillable = [
		'simcard_id',
		'description',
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
