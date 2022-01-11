<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\AlertDriverPivot;
    use App\Models\Bsa\Move\Web\AlertEventPivot;
    use App\Models\Bsa\Move\Web\AlertFuelConsumption;
    use App\Models\Bsa\Move\Web\AlertZone;
    use App\Models\Bsa\Move\Web\Device;
    use App\Models\Bsa\Move\Web\Event;
    use App\Models\Bsa\Move\Web\Geofence;
    use App\Models\Bsa\Move\Web\User;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class AlertModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'alerts';

        protected $casts = [
            'user_id' => 'int',
            'active'  => 'bool',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function devices()
        {
            return $this->belongsToMany(Device::class);
        }

        public function alert_driver_pivot()
        {
            return $this->hasOne(AlertDriverPivot::class);
        }

        public function alert_event_pivot()
        {
            return $this->hasOne(AlertEventPivot::class);
        }

        public function alert_fuel_consumptions()
        {
            return $this->hasMany(AlertFuelConsumption::class);
        }

        public function geofences()
        {
            return $this->belongsToMany(Geofence::class);
        }

        public function alert_zone()
        {
            return $this->hasOne(AlertZone::class);
        }

        public function events()
        {
            return $this->hasMany(Event::class);
        }
    }
