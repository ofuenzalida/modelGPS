<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class JobModel
     *
     * @property int                     $id
     * @property string|null             $client
     * @property string|null             $job_name
     * @property string|null             $job_address
     * @property string|null             $branch_office
     * @property string|null             $created_at_bk
     * @property int|null                $job_number
     * @property string|null             $date
     * @property string|null             $rut_client
     * @property string|null             $job_address_empty
     * @property string|null             $job_name_empty
     * @property Carbon|null             $created_at
     * @property Carbon|null             $updated_at
     * @property string|null             $deleted_at
     * @property int|null                $counter_pumping
     * @property int|null                $counter_not_pumping
     * @property string|null             $name
     * @property string|null             $latitude
     * @property string|null             $longitude
     * @property int|null                $geofences_id
     * @property string|null             $polygon
     * @property string|null             $polygon_color
     * @property string|null             $polygon_color_border
     * @property string|null             $polygon_color_tag
     * @property bool|null               $process_check_plant
     *
     * @property Collection|Plant[]      $plants
     * @property Collection|JobsDetail[] $jobs_details
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class JobModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'jobs';

        protected $casts = [
            'job_number'          => 'int',
            'counter_pumping'     => 'int',
            'counter_not_pumping' => 'int',
            'geofences_id'        => 'int',
            'process_check_plant' => 'bool',
        ];

        protected $fillable = [
            'client',
            'job_name',
            'job_address',
            'branch_office',
            'created_at_bk',
            'job_number',
            'date',
            'rut_client',
            'job_address_empty',
            'job_name_empty',
            'counter_pumping',
            'counter_not_pumping',
            'name',
            'latitude',
            'longitude',
            'geofences_id',
            'polygon',
            'polygon_color',
            'polygon_color_border',
            'polygon_color_tag',
            'process_check_plant',
        ];

        public function plants()
        {
            return $this->belongsToMany(PlantModel::class, 'jobs_x_plants', 'jobs_id', 'plants_id')
                        ->withPivot('id', 'deleted_at')
                        ->withTimestamps();
        }

        public function jobs_details()
        {
            return $this->hasMany(JobsDetailModel::class, 'jobs_id');
        }
    }
