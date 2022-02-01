<?php

    namespace App\Models\Bsa\MariaDb\Traccar;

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
     * @package App\Models\Bsa\MariaDb\Traccar
     */
    class UnregisteredDevicesLogModel extends Model
    {
        protected $connection   = 'mysql_bsa_traccar';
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
