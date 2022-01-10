<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Bsa\Move\GpsBsa\Base;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class FailedJobModel
 * 
 * @property int $id
 * @property string $connection
 * @property string $queue
 * @property string $payload
 * @property string $exception
 * @property Carbon $failed_at
 *
 * @package App\Models\Bsa\Move\GpsBsa\Base
 */
class FailedJobModel extends Model
{
	protected $connection = 'pgsql_bsa_move_gps_bsa';
	protected $table = 'failed_jobs';
	public $timestamps = false;

	protected $dates = [
		'failed_at'
	];
}
