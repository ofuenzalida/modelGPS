<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class AlertModel
     *
     * @property int                               $id
     * @property int|null                          $user_id
     * @property bool                              $active
     * @property string                            $name
     * @property string|null                       $type
     * @property string|null                       $schedules
     * @property string|null                       $notifications
     * @property string|null                       $data
     * @property Carbon                            $created_at
     * @property Carbon                            $updated_at
     *
     * @property User|null                         $user
     * @property Collection|Device[]               $devices
     * @property AlertDriverPivot                  $alert_driver_pivot
     * @property AlertEventPivot                   $alert_event_pivot
     * @property Collection|AlertFuelConsumption[] $alert_fuel_consumptions
     * @property Collection|Geofence[]             $geofences
     * @property AlertZone                         $alert_zone
     * @property Collection|Event[]                $events
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class AlertModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'alerts';

        protected $casts = [
            'user_id' => 'int',
            'active'  => 'bool',
        ];

        protected $fillable = [
            'user_id',
            'active',
            'name',
            'type',
            'schedules',
            'notifications',
            'data',
        ];

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }

        public function devices()
        {
            return $this->belongsToMany(DeviceModel::class);
        }

        public function alert_driver_pivot()
        {
            return $this->hasOne(AlertDriverPivotModel::class);
        }

        public function alert_event_pivot()
        {
            return $this->hasOne(AlertEventPivotModel::class);
        }

        public function alert_fuel_consumptions()
        {
            return $this->hasMany(AlertFuelConsumptionModel::class);
        }

        public function geofences()
        {
            return $this->belongsToMany(GeofenceModel::class);
        }

        public function alert_zone()
        {
            return $this->hasOne(AlertZoneModel::class);
        }

        public function events()
        {
            return $this->hasMany(EventModel::class);
        }
    }
