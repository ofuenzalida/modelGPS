<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class AlertDeviceModel
     *
     * @property int    $alert_id
     * @property int    $device_id
     *
     * @property Alert  $alert
     * @property Device $device
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class AlertDeviceModel extends Model
    {
        protected $connection   = 'mysql_bsa_tracking';
        protected $table        = 'alert_device';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'alert_id'  => 'int',
            'device_id' => 'int',
        ];

        protected $fillable = [
            'alert_id',
            'device_id',
        ];

        public function alert()
        {
            return $this->belongsTo(AlertModel::class);
        }

        public function device()
        {
            return $this->belongsTo(DeviceModel::class);
        }
    }
