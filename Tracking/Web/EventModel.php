<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class EventModel
     *
     * @property int           $id
     * @property int|null      $user_id
     * @property int|null      $device_id
     * @property int|null      $geofence_id
     * @property int|null      $position_id
     * @property int|null      $alert_id
     * @property string|null   $type
     * @property string        $message
     * @property string|null   $address
     * @property float|null    $altitude
     * @property float|null    $course
     * @property float|null    $latitude
     * @property float|null    $longitude
     * @property float|null    $power
     * @property float|null    $speed
     * @property Carbon|null   $time
     * @property bool          $deleted
     * @property Carbon        $created_at
     * @property Carbon        $updated_at
     * @property string|null   $additional
     *
     * @property Alert|null    $alert
     * @property Device|null   $device
     * @property Geofence|null $geofence
     * @property User|null     $user
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class EventModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'events';

        protected $casts = [
            'user_id'     => 'int',
            'device_id'   => 'int',
            'geofence_id' => 'int',
            'position_id' => 'int',
            'alert_id'    => 'int',
            'altitude'    => 'float',
            'course'      => 'float',
            'latitude'    => 'float',
            'longitude'   => 'float',
            'power'       => 'float',
            'speed'       => 'float',
            'deleted'     => 'bool',
        ];

        protected $dates = [
            'time',
        ];

        protected $fillable = [
            'user_id',
            'device_id',
            'geofence_id',
            'position_id',
            'alert_id',
            'type',
            'message',
            'address',
            'altitude',
            'course',
            'latitude',
            'longitude',
            'power',
            'speed',
            'time',
            'deleted',
            'additional',
        ];

        public function alert()
        {
            return $this->belongsTo(Alert::class);
        }

        public function device()
        {
            return $this->belongsTo(Device::class);
        }

        public function geofence()
        {
            return $this->belongsTo(Geofence::class);
        }

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
