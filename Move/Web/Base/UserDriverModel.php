<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\AlertDriverPivot;
    use App\Models\Bsa\Move\Web\Device;
    use App\Models\Bsa\Move\Web\User;
    use App\Models\Bsa\Move\Web\UserDevicePivot;
    use App\Models\Bsa\Move\Web\UserDriverPositionPivot;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class UserDriverModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'user_drivers';

        protected $casts = [
            'user_id'   => 'int',
            'device_id' => 'int',
        ];

        public function device()
        {
            return $this->belongsTo(Device::class);
        }

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function alert_driver_pivot()
        {
            return $this->hasOne(AlertDriverPivot::class, 'driver_id');
        }

        public function devices()
        {
            return $this->hasMany(Device::class, 'current_driver_id');
        }

        public function user_device_pivot()
        {
            return $this->hasOne(UserDevicePivot::class, 'current_driver_id');
        }

        public function user_driver_position_pivot()
        {
            return $this->hasOne(UserDriverPositionPivot::class, 'driver_id');
        }
    }
