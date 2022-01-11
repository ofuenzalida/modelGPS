<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class MobileAppLoginModel
     *
     * @property int         $id
     * @property Carbon      $login_date
     * @property string      $latitude
     * @property string      $longitude
     * @property int         $state
     * @property int         $drivers_id
     * @property int|null    $plants_id
     * @property int         $vehicles_id
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     * @property int|null    $record_type
     *
     * @property Driver      $driver
     * @property Plant|null  $plant
     * @property Vehicle     $vehicle
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class MobileAppLoginModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'mobile_app_logins';

        protected $casts = [
            'state'       => 'int',
            'drivers_id'  => 'int',
            'plants_id'   => 'int',
            'vehicles_id' => 'int',
            'record_type' => 'int',
        ];

        protected $dates = [
            'login_date',
        ];

        protected $fillable = [
            'login_date',
            'latitude',
            'longitude',
            'state',
            'drivers_id',
            'plants_id',
            'vehicles_id',
            'record_type',
        ];

        public function driver()
        {
            return $this->belongsTo(DriverModel::class, 'drivers_id');
        }

        public function plant()
        {
            return $this->belongsTo(PlantModel::class, 'plants_id');
        }

        public function vehicle()
        {
            return $this->belongsTo(VehicleModel::class, 'vehicles_id');
        }
    }
