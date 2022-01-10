<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Bsa\Move\GpsBsa\Base;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class MobileAppLoginsFuelModel
 * 
 * @property int $id
 * @property Carbon $login_date
 * @property string $latitude
 * @property string $longitude
 * @property int $state
 * @property int $mixers_type_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property string|null $name_mixer
 * @property int|null $record_type
 *
 * @package App\Models\Bsa\Move\GpsBsa\Base
 */
class MobileAppLoginsFuelModel extends Model
{
	use SoftDeletes;
	protected $connection = 'pgsql_bsa_move_gps_bsa';
	protected $table = 'mobile_app_logins_fuel';

	protected $casts = [
		'state' => 'int',
		'mixers_type_id' => 'int',
		'record_type' => 'int'
	];

	protected $dates = [
		'login_date'
	];
}
