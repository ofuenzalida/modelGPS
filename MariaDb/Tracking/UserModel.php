<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class UserModel
     *
     * @property int                           $id
     * @property bool                          $active
     * @property int|null                      $group_id
     * @property int|null                      $manager_id
     * @property int|null                      $billing_plan_id
     * @property int|null                      $map_id
     * @property int|null                      $devices_limit
     * @property string                        $email
     * @property string                        $password
     * @property string|null                   $api_token
     * @property string|null                   $remember_token
     * @property Carbon                        $subscription_expiration
     * @property Carbon                        $loged_at
     * @property string|null                   $api_hash
     * @property Carbon|null                   $api_hash_expire
     * @property string                        $available_maps
     * @property Carbon                        $sms_gateway_app_date
     * @property string|null                   $sms_gateway_params
     * @property string|null                   $open_geofence_groups
     * @property string|null                   $open_device_groups
     * @property int                           $week_start_day
     * @property int                           $top_toolbar_open
     * @property string                        $map_controls
     * @property Carbon                        $created_at
     * @property Carbon                        $updated_at
     * @property string                        $unit_of_altitude
     * @property string                        $lang
     * @property string                        $unit_of_distance
     * @property string                        $unit_of_capacity
     * @property int                           $timezone_id
     * @property bool                          $sms_gateway
     * @property string|null                   $sms_gateway_url
     * @property string|null                   $settings
     *
     * @property BillingPlan|null              $billing_plan
     * @property User|null                     $user
     * @property Collection|Alert[]            $alerts
     * @property Collection|CommandSchedule[]  $command_schedules
     * @property Collection|DeviceExpense[]    $device_expenses
     * @property Collection|DeviceGroup[]      $device_groups
     * @property Collection|DeviceIcon[]       $device_icons
     * @property Collection|DeviceSensor[]     $device_sensors
     * @property Collection|DeviceService[]    $device_services
     * @property Collection|Device[]           $devices
     * @property Collection|Event[]            $events
     * @property Collection|FcmToken[]         $fcm_tokens
     * @property Collection|GeofenceGroup[]    $geofence_groups
     * @property Collection|Geofence[]         $geofences
     * @property Collection|ReportLog[]        $report_logs
     * @property Collection|Report[]           $reports
     * @property Collection|Route[]            $routes
     * @property Collection|Schedule[]         $schedules
     * @property Collection|SendQueue[]        $send_queues
     * @property Collection|SentCommand[]      $sent_commands
     * @property Collection|Sharing[]          $sharings
     * @property SharingDevicePivot            $sharing_device_pivot
     * @property Collection|SmsEventsQueue[]   $sms_events_queues
     * @property Collection|Subscription[]     $subscriptions
     * @property Collection|Task[]             $tasks
     * @property Collection|UserDriver[]       $user_drivers
     * @property Collection|UserGprsTemplate[] $user_gprs_templates
     * @property Collection|MapIcon[]          $map_icons
     * @property UserPermission                $user_permission
     * @property Collection|UserSmsTemplate[]  $user_sms_templates
     * @property Collection|User[]             $users
     * @property Collection|UsersDst[]         $users_dsts
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class UserModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'users';

        protected $casts = [
            'active'           => 'bool',
            'group_id'         => 'int',
            'manager_id'       => 'int',
            'billing_plan_id'  => 'int',
            'map_id'           => 'int',
            'devices_limit'    => 'int',
            'week_start_day'   => 'int',
            'top_toolbar_open' => 'int',
            'timezone_id'      => 'int',
            'sms_gateway'      => 'bool',
        ];

        protected $dates = [
            'subscription_expiration',
            'loged_at',
            'api_hash_expire',
            'sms_gateway_app_date',
        ];

        protected $hidden = [
            'password',
            'api_token',
            'remember_token',
        ];

        protected $fillable = [
            'active',
            'group_id',
            'manager_id',
            'billing_plan_id',
            'map_id',
            'devices_limit',
            'email',
            'password',
            'api_token',
            'remember_token',
            'subscription_expiration',
            'loged_at',
            'api_hash',
            'api_hash_expire',
            'available_maps',
            'sms_gateway_app_date',
            'sms_gateway_params',
            'open_geofence_groups',
            'open_device_groups',
            'week_start_day',
            'top_toolbar_open',
            'map_controls',
            'unit_of_altitude',
            'lang',
            'unit_of_distance',
            'unit_of_capacity',
            'timezone_id',
            'sms_gateway',
            'sms_gateway_url',
            'settings',
        ];

        public function billing_plan()
        {
            return $this->belongsTo(BillingPlanModel::class);
        }

        public function user()
        {
            return $this->belongsTo(UserModel::class, 'manager_id');
        }

        public function alerts()
        {
            return $this->hasMany(AlertModel::class);
        }

        public function command_schedules()
        {
            return $this->hasMany(CommandScheduleModel::class);
        }

        public function device_expenses()
        {
            return $this->hasMany(DeviceExpenseModel::class);
        }

        public function device_groups()
        {
            return $this->hasMany(DeviceGroupModel::class);
        }

        public function device_icons()
        {
            return $this->hasMany(DeviceIconModel::class);
        }

        public function device_sensors()
        {
            return $this->hasMany(DeviceSensorModel::class);
        }

        public function device_services()
        {
            return $this->hasMany(DeviceServiceModel::class);
        }

        public function devices()
        {
            return $this->belongsToMany(DeviceModel::class, 'user_device_pivot')
                        ->withPivot('group_id', 'current_driver_id', 'active', 'current_geofences', 'current_events', 'timezone_id');
        }

        public function events()
        {
            return $this->hasMany(EventModel::class);
        }

        public function fcm_tokens()
        {
            return $this->hasMany(FcmTokenModel::class);
        }

        public function geofence_groups()
        {
            return $this->hasMany(GeofenceGroupModel::class);
        }

        public function geofences()
        {
            return $this->hasMany(GeofenceModel::class);
        }

        public function report_logs()
        {
            return $this->hasMany(ReportLogModel::class);
        }

        public function reports()
        {
            return $this->hasMany(ReportModel::class);
        }

        public function routes()
        {
            return $this->hasMany(RouteModel::class);
        }

        public function schedules()
        {
            return $this->hasMany(ScheduleModel::class);
        }

        public function send_queues()
        {
            return $this->hasMany(SendQueueModel::class);
        }

        public function sent_commands()
        {
            return $this->hasMany(SentCommandModel::class);
        }

        public function sharings()
        {
            return $this->hasMany(SharingModel::class);
        }

        public function sharing_device_pivot()
        {
            return $this->hasOne(SharingDevicePivotModel::class);
        }

        public function sms_events_queues()
        {
            return $this->hasMany(SmsEventsQueueModel::class);
        }

        public function subscriptions()
        {
            return $this->hasMany(SubscriptionModel::class);
        }

        public function tasks()
        {
            return $this->hasMany(TaskModel::class);
        }

        public function user_drivers()
        {
            return $this->hasMany(UserDriverModel::class);
        }

        public function user_gprs_templates()
        {
            return $this->hasMany(UserGprsTemplateModel::class);
        }

        public function map_icons()
        {
            return $this->belongsToMany(MapIconModel::class, 'user_map_icons')
                        ->withPivot('id', 'active', 'name', 'description', 'coordinates')
                        ->withTimestamps();
        }

        public function user_permission()
        {
            return $this->hasOne(UserPermissionModel::class);
        }

        public function user_sms_templates()
        {
            return $this->hasMany(UserSmsTemplateModel::class);
        }

        public function users()
        {
            return $this->hasMany(UserModel::class, 'manager_id');
        }

        public function users_dsts()
        {
            return $this->hasMany(UsersDstModel::class);
        }
    }
