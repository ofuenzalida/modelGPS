<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Bsa\Move\GpsBsa\Base;

use App\Models\Bsa\Move\GpsBsa\Plant;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class PlantsHistoryModel
 * 
 * @property int $id
 * @property string|null $plant_code
 * @property string|null $addr_line_1
 * @property string|null $name
 * @property string|null $short_name
 * @property string|null $addr_postcd
 * @property string|null $description
 * @property int $plants_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property int|null $plants_zones_id
 * @property int|null $plants_geofences_id
 * @property int|null $tkting_dev_type
 * 
 * @property Plant $plant
 *
 * @package App\Models\Bsa\Move\GpsBsa\Base
 */
class PlantsHistoryModel extends Model
{
	use SoftDeletes;
	protected $connection = 'pgsql_bsa_move_gps_bsa';
	protected $table = 'plants_history';

	protected $casts = [
		'plants_id' => 'int',
		'plants_zones_id' => 'int',
		'plants_geofences_id' => 'int',
		'tkting_dev_type' => 'int'
	];

	public function plant()
	{
		return $this->belongsTo(Plant::class, 'plants_id');
	}
}
