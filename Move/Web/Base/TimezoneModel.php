<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Device;
    use App\Models\Bsa\Move\Web\UserDevicePivot;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class TimezoneModel
     *
     * @property int                 $id
     * @property float               $order
     * @property string              $title
     * @property string|null         $zone
     * @property string|null         $prefix
     * @property string|null         $time
     *
     * @property Collection|Device[] $devices
     * @property UserDevicePivot     $user_device_pivot
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class TimezoneModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'timezones';
        public    $timestamps = FALSE;

        protected $casts = [
            'order' => 'float',
        ];

        public function devices()
        {
            return $this->hasMany(Device::class);
        }

        public function user_device_pivot()
        {
            return $this->hasOne(UserDevicePivot::class);
        }
    }
