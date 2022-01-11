<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class AlertDeviceModel extends Model
    {
        protected $connection   = 'mysql_tracking_web';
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
            return $this->belongsTo(Alert::class);
        }

        public function device()
        {
            return $this->belongsTo(Device::class);
        }
    }
