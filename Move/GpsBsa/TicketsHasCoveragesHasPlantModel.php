<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\TicketsHasCoveragesHasPlantModel as BaseTicketsHasCoveragesHasPlantModel;

class TicketsHasCoveragesHasPlantModel extends BaseTicketsHasCoveragesHasPlantModel
{
	protected $fillable = [
		'coverages_id',
		'tickets_id',
		'is_coverage'
	];
}
