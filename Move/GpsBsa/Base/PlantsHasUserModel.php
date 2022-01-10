<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Bsa\Move\GpsBsa\Base;

use App\Models\Bsa\Move\GpsBsa\Plant;
use App\Models\Bsa\Move\GpsBsa\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PlantsHasUserModel
 * 
 * @property int $id
 * @property int $plants_id
 * @property int $users_id
 * @property bool|null $view_vehicle
 * @property bool|null $view_geofence
 * 
 * @property Plant $plant
 * @property User $user
 *
 * @package App\Models\Bsa\Move\GpsBsa\Base
 */
class PlantsHasUserModel extends Model
{
	protected $connection = 'pgsql_bsa_move_gps_bsa';
	protected $table = 'plants_has_users';
	public $timestamps = false;

	protected $casts = [
		'plants_id' => 'int',
		'users_id' => 'int',
		'view_vehicle' => 'bool',
		'view_geofence' => 'bool'
	];

	public function plant()
	{
		return $this->belongsTo(Plant::class, 'plants_id');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'users_id');
	}
}
