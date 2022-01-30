<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class UserDriverModel
     *
     * @property int                     $id
     * @property int                     $user_id
     * @property int|null                $device_id
     * @property string|null             $device_port
     * @property string|null             $name
     * @property string|null             $rfid
     * @property string|null             $phone
     * @property string|null             $email
     * @property string|null             $description
     * @property Carbon                  $created_at
     * @property Carbon                  $updated_at
     *
     * @property Device|null             $device
     * @property User                    $user
     * @property AlertDriverPivot        $alert_driver_pivot
     * @property Collection|Device[]     $devices
     * @property UserDevicePivot         $user_device_pivot
     * @property UserDriverPositionPivot $user_driver_position_pivot
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class UserDriverModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'user_drivers';

        protected $casts = [
            'user_id'   => 'int',
            'device_id' => 'int',
        ];

        protected $fillable = [
            'user_id',
            'device_id',
            'device_port',
            'name',
            'rfid',
            'phone',
            'email',
            'description',
        ];

        public function device()
        {
            return $this->belongsTo(DeviceModel::class);
        }

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }

        public function alert_driver_pivot()
        {
            return $this->hasOne(AlertDriverPivotModel::class, 'driver_id');
        }

        public function devices()
        {
            return $this->hasMany(DeviceModel::class, 'current_driver_id');
        }

        public function user_device_pivot()
        {
            return $this->hasOne(UserDevicePivotModel::class, 'current_driver_id');
        }

        public function user_driver_position_pivot()
        {
            return $this->hasOne(UserDriverPositionPivotModel::class, 'driver_id');
        }
    }
