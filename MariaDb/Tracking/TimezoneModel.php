<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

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
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class TimezoneModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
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
            return $this->hasMany(DeviceModel::class);
        }

        public function user_device_pivot()
        {
            return $this->hasOne(UserDevicePivotModel::class);
        }
    }
