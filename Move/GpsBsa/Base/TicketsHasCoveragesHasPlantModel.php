<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models\Bsa\Move\GpsBsa\Base;

use App\Models\Bsa\Move\GpsBsa\Coverage;
use App\Models\Bsa\Move\GpsBsa\Ticket;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class TicketsHasCoveragesHasPlantModel
 * 
 * @property int $id
 * @property int $coverages_id
 * @property int $tickets_id
 * @property int|null $is_coverage
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Coverage $coverage
 * @property Ticket $ticket
 *
 * @package App\Models\Bsa\Move\GpsBsa\Base
 */
class TicketsHasCoveragesHasPlantModel extends Model
{
	use SoftDeletes;
	protected $connection = 'pgsql_bsa_move_gps_bsa';
	protected $table = 'tickets_has_coverages_has_plants';

	protected $casts = [
		'coverages_id' => 'int',
		'tickets_id' => 'int',
		'is_coverage' => 'int'
	];

	public function coverage()
	{
		return $this->belongsTo(Coverage::class, 'coverages_id');
	}

	public function ticket()
	{
		return $this->belongsTo(Ticket::class, 'tickets_id');
	}
}
