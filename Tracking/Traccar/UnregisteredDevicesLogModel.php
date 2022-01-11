<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Traccar;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class UnregisteredDevicesLogModel
     *
     * @property string      $imei
     * @property int|null    $port
     * @property string|null $ip
     * @property Carbon      $date
     * @property int         $times
     *
     * @package App\Models\Bsa\Tracking\Traccar
     */
    class UnregisteredDevicesLogModel extends Model
    {
        protected $connection   = 'mysql_tracking_traccar';
        protected $table        = 'unregistered_devices_log';
        protected $primaryKey   = 'imei';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'port'  => 'int',
            'times' => 'int',
        ];

        protected $dates = [
            'date',
        ];

        protected $fillable = [
            'port',
            'ip',
            'date',
            'times',
        ];
    }
