<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class VehiclesBulkModel
     *
     * @property int               $id
     * @property string|null       $name
     * @property string|null       $lic_num
     * @property string|null       $trademark
     * @property string|null       $owner_name
     * @property string|null       $drivers
     * @property int|null          $plants_id
     * @property int|null          $vehicles_types_id
     * @property int|null          $devices_id
     * @property string|null       $latitude
     * @property string|null       $longitude
     * @property string|null       $altitude
     * @property float|null        $course
     * @property float|null        $speed
     * @property int|null          $rpm
     * @property int|null          $gps_imei
     * @property float|null        $power_gps
     * @property float|null        $power_truck
     * @property int|null          $odometer
     * @property int|null          $horometer
     * @property int|null          $state
     * @property string|null       $latest_positions
     * @property string|null       $latest_positions_new
     * @property Carbon|null       $device_time
     * @property Carbon|null       $server_time
     * @property Carbon|null       $device_time_local
     * @property int|null          $speed_limit
     * @property int|null          $rpm_limit
     * @property int|null          $drivers_id
     * @property Carbon|null       $created_at
     * @property Carbon|null       $updated_at
     * @property string|null       $deleted_at
     *
     * @property Plant|null        $plant
     * @property VehiclesType|null $vehicles_type
     * @property Driver|null       $driver
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class VehiclesBulkModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'vehicles_bulks';

        protected $casts = [
            'plants_id'         => 'int',
            'vehicles_types_id' => 'int',
            'devices_id'        => 'int',
            'course'            => 'float',
            'speed'             => 'float',
            'rpm'               => 'int',
            'gps_imei'          => 'int',
            'power_gps'         => 'float',
            'power_truck'       => 'float',
            'odometer'          => 'int',
            'horometer'         => 'int',
            'state'             => 'int',
            'speed_limit'       => 'int',
            'rpm_limit'         => 'int',
            'drivers_id'        => 'int',
        ];

        protected $dates = [
            'device_time',
            'server_time',
            'device_time_local',
        ];

        protected $fillable = [
            'name',
            'lic_num',
            'trademark',
            'owner_name',
            'drivers',
            'plants_id',
            'vehicles_types_id',
            'devices_id',
            'latitude',
            'longitude',
            'altitude',
            'course',
            'speed',
            'rpm',
            'gps_imei',
            'power_gps',
            'power_truck',
            'odometer',
            'horometer',
            'state',
            'latest_positions',
            'latest_positions_new',
            'device_time',
            'server_time',
            'device_time_local',
            'speed_limit',
            'rpm_limit',
            'drivers_id',
        ];

        public function plant()
        {
            return $this->belongsTo(PlantModel::class, 'plants_id');
        }

        public function vehicles_type()
        {
            return $this->belongsTo(VehiclesTypeModel::class, 'vehicles_types_id');
        }

        public function driver()
        {
            return $this->belongsTo(DriverModel::class, 'drivers_id');
        }
    }
