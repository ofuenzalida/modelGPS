<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class DeviceModel
     *
     * @property int                          $id
     * @property int|null                     $user_id
     * @property int|null                     $current_driver_id
     * @property int|null                     $timezone_id
     * @property int                          $traccar_device_id
     * @property int|null                     $icon_id
     * @property string                       $icon_colors
     * @property bool                         $active
     * @property bool                         $deleted
     * @property string                       $name
     * @property string                       $imei
     * @property int|null                     $fuel_measurement_id
     * @property float                        $fuel_quantity
     * @property float                        $fuel_price
     * @property float                        $fuel_per_km
     * @property string|null                  $sim_number
     * @property string|null                  $device_model
     * @property string|null                  $plate_number
     * @property string|null                  $vin
     * @property string|null                  $registration_number
     * @property string|null                  $object_owner
     * @property string|null                  $additional_notes
     * @property Carbon                       $expiration_date
     * @property Carbon                       $sim_expiration_date
     * @property Carbon                       $sim_activation_date
     * @property Carbon                       $installation_date
     * @property string|null                  $tail_color
     * @property int|null                     $tail_length
     * @property string|null                  $engine_hours
     * @property string|null                  $detect_engine
     * @property int|null                     $min_moving_speed
     * @property int|null                     $min_fuel_fillings
     * @property int|null                     $min_fuel_thefts
     * @property bool                         $snap_to_road
     * @property bool                         $gprs_templates_only
     * @property bool|null                    $valid_by_avg_speed
     * @property string|null                  $parameters
     * @property string|null                  $currents
     * @property Carbon                       $created_at
     * @property Carbon                       $updated_at
     * @property string|null                  $forward
     * @property bool|null                    $fracttal_send_kms
     * @property bool|null                    $fracttal_send_hours
     * @property int|null                     $truck_code
     * @property int|null                     $is_active_tg20_command
     *
     * @property UserDriver|null              $user_driver
     * @property DeviceFuelMeasurement|null   $device_fuel_measurement
     * @property DeviceIcon|null              $device_icon
     * @property Timezone|null                $timezone
     * @property User|null                    $user
     * @property Collection|Alert[]           $alerts
     * @property Collection|CommandSchedule[] $command_schedules
     * @property Collection|DeviceCamera[]    $device_cameras
     * @property Collection|DeviceExpense[]   $device_expenses
     * @property Collection|DeviceService[]   $device_services
     * @property Collection|Event[]           $events
     * @property Collection|Report[]          $reports
     * @property Collection|SentCommand[]     $sent_commands
     * @property Collection|Sharing[]         $sharings
     * @property Collection|Task[]            $tasks
     * @property Collection|User[]            $users
     * @property UserDriverPositionPivot      $user_driver_position_pivot
     * @property Collection|UserDriver[]      $user_drivers
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class DeviceModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'devices';

        protected $casts = [
            'user_id'                => 'int',
            'current_driver_id'      => 'int',
            'timezone_id'            => 'int',
            'traccar_device_id'      => 'int',
            'icon_id'                => 'int',
            'active'                 => 'bool',
            'deleted'                => 'bool',
            'fuel_measurement_id'    => 'int',
            'fuel_quantity'          => 'float',
            'fuel_price'             => 'float',
            'fuel_per_km'            => 'float',
            'tail_length'            => 'int',
            'min_moving_speed'       => 'int',
            'min_fuel_fillings'      => 'int',
            'min_fuel_thefts'        => 'int',
            'snap_to_road'           => 'bool',
            'gprs_templates_only'    => 'bool',
            'valid_by_avg_speed'     => 'bool',
            'fracttal_send_kms'      => 'bool',
            'fracttal_send_hours'    => 'bool',
            'truck_code'             => 'int',
            'is_active_tg20_command' => 'int',
        ];

        protected $dates = [
            'expiration_date',
            'sim_expiration_date',
            'sim_activation_date',
            'installation_date',
        ];

        protected $fillable = [
            'user_id',
            'current_driver_id',
            'timezone_id',
            'traccar_device_id',
            'icon_id',
            'icon_colors',
            'active',
            'deleted',
            'name',
            'imei',
            'fuel_measurement_id',
            'fuel_quantity',
            'fuel_price',
            'fuel_per_km',
            'sim_number',
            'device_model',
            'plate_number',
            'vin',
            'registration_number',
            'object_owner',
            'additional_notes',
            'expiration_date',
            'sim_expiration_date',
            'sim_activation_date',
            'installation_date',
            'tail_color',
            'tail_length',
            'engine_hours',
            'detect_engine',
            'min_moving_speed',
            'min_fuel_fillings',
            'min_fuel_thefts',
            'snap_to_road',
            'gprs_templates_only',
            'valid_by_avg_speed',
            'parameters',
            'currents',
            'forward',
            'fracttal_send_kms',
            'fracttal_send_hours',
            'truck_code',
            'is_active_tg20_command',
        ];

        public function user_driver()
        {
            return $this->belongsTo(UserDriverModel::class, 'current_driver_id');
        }

        public function device_fuel_measurement()
        {
            return $this->belongsTo(DeviceFuelMeasurementModel::class, 'fuel_measurement_id');
        }

        public function device_icon()
        {
            return $this->belongsTo(DeviceIconModel::class, 'icon_id');
        }

        public function timezone()
        {
            return $this->belongsTo(TimezoneModel::class);
        }

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }

        public function alerts()
        {
            return $this->belongsToMany(AlertModel::class);
        }

        public function command_schedules()
        {
            return $this->belongsToMany(CommandScheduleModel::class)
                        ->withPivot('id')
                        ->withTimestamps();
        }

        public function device_cameras()
        {
            return $this->hasMany(DeviceCameraModel::class);
        }

        public function device_expenses()
        {
            return $this->hasMany(DeviceExpenseModel::class);
        }

        public function device_services()
        {
            return $this->hasMany(DeviceServiceModel::class);
        }

        public function events()
        {
            return $this->hasMany(EventModel::class);
        }

        public function reports()
        {
            return $this->belongsToMany(ReportModel::class, 'report_device_pivot');
        }

        public function sent_commands()
        {
            return $this->hasMany(SentCommandModel::class, 'device_imei', 'imei');
        }

        public function sharings()
        {
            return $this->belongsToMany(SharingModel::class, 'sharing_device_pivot')
                        ->withPivot('user_id', 'expiration_date', 'active');
        }

        public function tasks()
        {
            return $this->hasMany(TaskModel::class);
        }

        public function users()
        {
            return $this->belongsToMany(UserModel::class, 'user_device_pivot')
                        ->withPivot('group_id', 'current_driver_id', 'active', 'current_geofences', 'current_events', 'timezone_id');
        }

        public function user_driver_position_pivot()
        {
            return $this->hasOne(UserDriverPositionPivotModel::class);
        }

        public function user_drivers()
        {
            return $this->hasMany(UserDriverModel::class);
        }
    }
