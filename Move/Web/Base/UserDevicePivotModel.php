<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Device;
    use App\Models\Bsa\Move\Web\DeviceGroup;
    use App\Models\Bsa\Move\Web\Timezone;
    use App\Models\Bsa\Move\Web\User;
    use App\Models\Bsa\Move\Web\UserDriver;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class UserDevicePivotModel
     *
     * @property int              $user_id
     * @property int              $device_id
     * @property int|null         $group_id
     * @property int|null         $current_driver_id
     * @property bool             $active
     * @property string|null      $current_geofences
     * @property string|null      $current_events
     * @property int|null         $timezone_id
     *
     * @property UserDriver|null  $user_driver
     * @property Device           $device
     * @property DeviceGroup|null $device_group
     * @property Timezone|null    $timezone
     * @property User             $user
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class UserDevicePivotModel extends Model
    {
        protected $connection   = 'mysql_bsa_move_web';
        protected $table        = 'user_device_pivot';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'user_id'           => 'int',
            'device_id'         => 'int',
            'group_id'          => 'int',
            'current_driver_id' => 'int',
            'active'            => 'bool',
            'timezone_id'       => 'int',
        ];

        public function user_driver()
        {
            return $this->belongsTo(UserDriver::class, 'current_driver_id');
        }

        public function device()
        {
            return $this->belongsTo(Device::class);
        }

        public function device_group()
        {
            return $this->belongsTo(DeviceGroup::class, 'group_id');
        }

        public function timezone()
        {
            return $this->belongsTo(Timezone::class);
        }

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
