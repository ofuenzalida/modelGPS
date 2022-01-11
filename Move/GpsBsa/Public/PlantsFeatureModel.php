<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class PlantsFeatureModel
     *
     * @property int         $id
     * @property int|null    $plants_id
     * @property int|null    $ticket_radius
     * @property int|null    $ticket_divider
     * @property int|null    $job_radius
     * @property string|null $job_colour
     * @property string|null $job_colour_pumping
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     *
     * @property Plant|null  $plant
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class PlantsFeatureModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'plants_features';

        protected $casts = [
            'plants_id'      => 'int',
            'ticket_radius'  => 'int',
            'ticket_divider' => 'int',
            'job_radius'     => 'int',
        ];

        protected $fillable = [
            'plants_id',
            'ticket_radius',
            'ticket_divider',
            'job_radius',
            'job_colour',
            'job_colour_pumping',
        ];

        public function plant()
        {
            return $this->belongsTo(Plant::class, 'plants_id');
        }
    }
