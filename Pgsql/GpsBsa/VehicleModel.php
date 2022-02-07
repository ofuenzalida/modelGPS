<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class VehicleModel
     *
     * @property int                          $id
     * @property string|null                  $truck_code
     * @property string|null                  $lic_num
     * @property string|null                  $descr
     * @property string|null                  $owner_name
     * @property string|null                  $truck_date
     * @property string|null                  $assgn_driv_empl_code
     * @property string|null                  $truck_type
     * @property string|null                  $min_load_size
     * @property string|null                  $max_load_size
     * @property string|null                  $assgn_plant_code
     * @property string|null                  $prim_trlr_code
     * @property int|null                     $signl_unit_code
     * @property int|null                     $inactive_code
     * @property int|null                     $gps_imei
     * @property int|null                     $device_id
     * @property int|null                     $movil_imei
     * @property int|null                     $drivers_id
     * @property int|null                     $plants_id
     * @property int|null                     $state
     * @property int|null                     $truck_type_id
     * @property int|null                     $workshops_id
     * @property Carbon|null                  $created_at
     * @property Carbon|null                  $updated_at
     * @property string|null                  $deleted_at
     * @property string|null                  $name
     * @property int|null                     $systems_id
     * @property string|null                  $latitude
     * @property string|null                  $longitude
     * @property float|null                   $power
     * @property string|null                  $latest_positions
     * @property int|null                     $odometer
     * @property int|null                     $horometer
     * @property bool|null                    $ignition
     * @property int|null                     $engine_temp
     * @property int|null                     $fuel_level
     * @property int|null                     $rpm
     * @property float|null                   $power_gps
     * @property float|null                   $power_truck
     * @property int|null                     $sensor_download
     * @property Carbon|null                  $device_time
     * @property float|null                   $speed
     * @property float|null                   $course
     * @property int|null                     $tickets_id
     * @property bool                         $transmit
     * @property string|null                  $latest_positions_new
     * @property bool                         $transmit_5min
     * @property bool                         $failure
     * @property Carbon|null                  $device_time_local
     * @property string|null                  $latitude_previous
     * @property string|null                  $longitude_previous
     * @property int|null                     $rssi
     * @property int|null                     $operator
     * @property int|null                     $rpm_limit
     * @property int|null                     $speed_limit
     * @property int|null                     $satellites
     *
     * @property Driver|null                  $driver
     * @property Plant|null                   $plant
     * @property VehiclesType|null            $vehicles_type
     * @property Collection|Device[]          $devices
     * @property Collection|Login[]           $logins
     * @property Collection|MobileAppSo[]     $mobile_app_sos
     * @property Collection|So[]              $sos
     * @property Collection|VehiclesHistory[] $vehicles_histories
     * @property Collection|TicketsMovement[] $tickets_movements
     * @property Collection|MobileAppLogin[]  $mobile_app_logins
     * @property Collection|Ticket[]          $tickets
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa
     */
    class VehicleModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'vehicles';

        protected $casts = [
            'assgn_plant_code' => 'string',
            'signl_unit_code'  => 'int',
            'inactive_code'    => 'int',
            'gps_imei'         => 'int',
            'device_id'        => 'int',
            'movil_imei'       => 'int',
            'drivers_id'       => 'int',
            'plants_id'        => 'int',
            'state'            => 'int',
            'truck_type_id'    => 'int',
            'workshops_id'     => 'int',
            'systems_id'       => 'int',
            'power'            => 'float',
            'odometer'         => 'int',
            'horometer'        => 'int',
            'ignition'         => 'bool',
            'engine_temp'      => 'int',
            'fuel_level'       => 'int',
            'rpm'              => 'int',
            'power_gps'        => 'float',
            'power_truck'      => 'float',
            'sensor_download'  => 'int',
            'speed'            => 'float',
            'course'           => 'float',
            'tickets_id'       => 'int',
            'transmit'         => 'bool',
            'transmit_5min'    => 'bool',
            'failure'          => 'bool',
            'rssi'             => 'int',
            'operator'         => 'int',
            'rpm_limit'        => 'int',
            'speed_limit'      => 'int',
            'satellites'       => 'int',
        ];

        protected $dates = [
            'device_time',
            'device_time_local',
        ];

        protected $fillable = [
            'truck_code',
            'lic_num',
            'descr',
            'owner_name',
            'truck_date',
            'assgn_driv_empl_code',
            'truck_type',
            'min_load_size',
            'max_load_size',
            'assgn_plant_code',
            'prim_trlr_code',
            'signl_unit_code',
            'inactive_code',
            'gps_imei',
            'device_id',
            'movil_imei',
            'drivers_id',
            'plants_id',
            'state',
            'truck_type_id',
            'workshops_id',
            'name',
            'systems_id',
            'latitude',
            'longitude',
            'power',
            'latest_positions',
            'odometer',
            'horometer',
            'ignition',
            'engine_temp',
            'fuel_level',
            'rpm',
            'power_gps',
            'power_truck',
            'sensor_download',
            'device_time',
            'speed',
            'course',
            'tickets_id',
            'transmit',
            'latest_positions_new',
            'transmit_5min',
            'failure',
            'device_time_local',
            'latitude_previous',
            'longitude_previous',
            'rssi',
            'operator',
            'rpm_limit',
            'speed_limit',
            'satellites',
        ];

        public function driver()
        {
            return $this->belongsTo(DriverModel::class, 'drivers_id');
        }

        public function plant()
        {
            return $this->belongsTo(PlantModel::class, 'plants_id');
        }

        public function vehicles_type()
        {
            return $this->belongsTo(VehiclesTypeModel::class, 'truck_type_id');
        }

        public function devices()
        {
            return $this->hasMany(DeviceModel::class, 'vehicles_id');
        }

        public function logins()
        {
            return $this->hasMany(LoginModel::class, 'vehicles_id');
        }

        public function mobile_app_sos()
        {
            return $this->hasMany(MobileAppSoModel::class, 'vehicles_id');
        }

        public function sos()
        {
            return $this->hasMany(SoModel::class, 'vehicles_id');
        }

        public function vehicles_histories()
        {
            return $this->hasMany(VehiclesHistoryModel::class, 'vehicles_id');
        }

        public function tickets_movements()
        {
            return $this->hasMany(TicketsMovementModel::class, 'vehicles_id');
        }

        public function mobile_app_logins()
        {
            return $this->hasMany(MobileAppLoginModel::class, 'vehicles_id');
        }

        public function tickets()
        {
            return $this->hasMany(TicketModel::class, 'vehicles_id');
        }
    }
