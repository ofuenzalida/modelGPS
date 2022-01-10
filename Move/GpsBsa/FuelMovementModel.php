<?php

namespace App\Models\Bsa\Move\GpsBsa;

use App\Models\Bsa\Move\GpsBsa\Base\FuelMovementModel as BaseFuelMovementModel;

class FuelMovementModel extends BaseFuelMovementModel
{
	protected $fillable = [
		'date',
		'guide',
		'invoice',
		'liters_income',
		'pump',
		'counter_initial',
		'counter_final',
		'liters_consumed',
		'odometer',
		'hourmeter',
		'observation',
		'liters_consumed_accumulated',
		'mixers_type_id',
		'veh_eqp',
		'num_ppu',
		'plant'
	];
}
