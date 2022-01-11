<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Bsa\Move\GpsBsa\Base;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class FuelMovementModel
 * 
 * @property int $id
 * @property Carbon|null $date
 * @property string|null $guide
 * @property string|null $invoice
 * @property int|null $liters_income
 * @property int|null $pump
 * @property int|null $counter_initial
 * @property int|null $counter_final
 * @property int|null $liters_consumed
 * @property int|null $odometer
 * @property int|null $hourmeter
 * @property string|null $observation
 * @property int|null $liters_consumed_accumulated
 * @property int|null $mixers_type_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property string|null $veh_eqp
 * @property string|null $num_ppu
 * @property string|null $plant
 *
 * @package App\Models\Bsa\Move\GpsBsa\Base
 */
class FuelMovementModel extends Model
{
	use SoftDeletes;
	protected $connection = 'pgsql_bsa_move_gps_bsa';
	protected $table = 'fuel_movement';

	protected $casts = [
		'liters_income' => 'int',
		'pump' => 'int',
		'counter_initial' => 'int',
		'counter_final' => 'int',
		'liters_consumed' => 'int',
		'odometer' => 'int',
		'hourmeter' => 'int',
		'liters_consumed_accumulated' => 'int',
		'mixers_type_id' => 'int'
	];

	protected $dates = [
		'date'
	];
}
