<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Bsa\Move\GpsBsa\Base;

use App\Models\Bsa\Move\GpsBsa\Driver;
use App\Models\Bsa\Move\GpsBsa\Plant;
use App\Models\Bsa\Move\GpsBsa\Vehicle;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class MobileAppSoModel
 * 
 * @property int $id
 * @property int $vehicles_id
 * @property int|null $plants_id
 * @property int|null $drivers_id
 * @property string|null $latitude
 * @property string|null $longitude
 * @property string|null $description
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Vehicle $vehicle
 * @property Plant|null $plant
 * @property Driver|null $driver
 *
 * @package App\Models\Bsa\Move\GpsBsa\Base
 */
class MobileAppSoModel extends Model
{
	use SoftDeletes;
	protected $connection = 'pgsql_bsa_move_gps_bsa';
	protected $table = 'mobile_app_sos';

	protected $casts = [
		'vehicles_id' => 'int',
		'plants_id' => 'int',
		'drivers_id' => 'int'
	];

	public function vehicle()
	{
		return $this->belongsTo(Vehicle::class, 'vehicles_id');
	}

	public function plant()
	{
		return $this->belongsTo(Plant::class, 'plants_id');
	}

	public function driver()
	{
		return $this->belongsTo(Driver::class, 'drivers_id');
	}
}
