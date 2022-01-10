<?php

namespace App\Models\Bsa\Move\GpsBsa\Report;

use App\Models\Bsa\Move\GpsBsa\Report\Base\StateSendFailInPlantModel as BaseStateSendFailInPlantModel;

class StateSendFailInPlantModel extends BaseStateSendFailInPlantModel
{
	protected $fillable = [
		'tickets_id',
		'vehicles_id',
		'plants_id',
		'drivers_id',
		'state_latest'
	];
}
