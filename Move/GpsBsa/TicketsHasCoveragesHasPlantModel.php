<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class TicketsHasCoveragesHasPlantModel
     *
     * @property int         $id
     * @property int         $coverages_id
     * @property int         $tickets_id
     * @property int|null    $is_coverage
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     *
     * @property Coverage    $coverage
     * @property Ticket      $ticket
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class TicketsHasCoveragesHasPlantModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'tickets_has_coverages_has_plants';

        protected $casts = [
            'coverages_id' => 'int',
            'tickets_id'   => 'int',
            'is_coverage'  => 'int',
        ];

        protected $fillable = [
            'coverages_id',
            'tickets_id',
            'is_coverage',
        ];

        public function coverage()
        {
            return $this->belongsTo(CoverageModel::class, 'coverages_id');
        }

        public function ticket()
        {
            return $this->belongsTo(TicketModel::class, 'tickets_id');
        }
    }
