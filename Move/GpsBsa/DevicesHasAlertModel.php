<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class DevicesHasAlertModel
     *
     * @property int          $devices_id
     * @property int          $alerts_id
     * @property int          $id
     *
     * @property Device       $device
     * @property DevicesAlert $devices_alert
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class DevicesHasAlertModel extends Model
    {
        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'devices_has_alerts';
        public    $timestamps = FALSE;

        protected $casts = [
            'devices_id' => 'int',
            'alerts_id'  => 'int',
        ];

        protected $fillable = [
            'devices_id',
            'alerts_id',
        ];

        public function device()
        {
            return $this->belongsTo(DeviceModel::class, 'devices_id');
        }

        public function devices_alert()
        {
            return $this->belongsTo(DevicesAlertModel::class, 'alerts_id');
        }
    }
