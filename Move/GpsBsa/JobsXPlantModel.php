<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class JobsXPlantModel
     *
     * @property int         $id
     * @property int         $plants_id
     * @property int         $jobs_id
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     *
     * @property Plant       $plant
     * @property Job         $job
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class JobsXPlantModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'jobs_x_plants';

        protected $casts = [
            'plants_id' => 'int',
            'jobs_id'   => 'int',
        ];

        protected $fillable = [
            'plants_id',
            'jobs_id',
        ];

        public function plant()
        {
            return $this->belongsTo(PlantModel::class, 'plants_id');
        }

        public function job()
        {
            return $this->belongsTo(JobModel::class, 'jobs_id');
        }
    }
