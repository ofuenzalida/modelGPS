<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa\Report;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class VehicleLostSatelliteModel
     *
     * @property int                  $id
     * @property int|null             $tickets_id
     * @property int|null             $vehicles_id
     * @property int|null             $plants_id
     * @property int|null             $drivers_id
     * @property int                  $rpm
     * @property string|null          $latitude
     * @property string|null          $longitude
     * @property float|null           $speed
     * @property float|null           $course
     * @property int|null             $odometer
     * @property int|null             $horometer
     * @property int|null             $assgn_plant_code
     * @property int|null             $device_id
     * @property Carbon|null          $device_time_local
     * @property Carbon|null          $device_time
     * @property float|null           $power_gps
     * @property float|null           $power_truck
     * @property int|null             $satellites
     * @property Carbon|null          $created_at
     * @property Carbon|null          $updated_at
     * @property string|null          $deleted_at
     *
     * @property VehicleWorkshop|null $vehicle_workshop
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa\Report
     */
    class VehicleLostSatelliteModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'report.vehicle_lost_satellite';

        protected $casts = [
            'tickets_id'       => 'int',
            'vehicles_id'      => 'int',
            'plants_id'        => 'int',
            'drivers_id'       => 'int',
            'rpm'              => 'int',
            'speed'            => 'float',
            'course'           => 'float',
            'odometer'         => 'int',
            'horometer'        => 'int',
            'assgn_plant_code' => 'int',
            'device_id'        => 'int',
            'power_gps'        => 'float',
            'power_truck'      => 'float',
            'satellites'       => 'int',
        ];

        protected $dates = [
            'device_time_local',
            'device_time',
        ];

        protected $fillable = [
            'tickets_id',
            'vehicles_id',
            'plants_id',
            'drivers_id',
            'rpm',
            'latitude',
            'longitude',
            'speed',
            'course',
            'odometer',
            'horometer',
            'assgn_plant_code',
            'device_id',
            'device_time_local',
            'device_time',
            'power_gps',
            'power_truck',
            'satellites',
        ];

        public function vehicle_workshop()
        {
            return $this->belongsTo(VehicleWorkshopModel::class, 'drivers_id');
        }
    }
