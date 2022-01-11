<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class TimezoneModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'timezones';
        public    $timestamps = FALSE;

        protected $casts = [
            'order' => 'float',
        ];

        protected $fillable = [
            'order',
            'title',
            'zone',
            'prefix',
            'time',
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
