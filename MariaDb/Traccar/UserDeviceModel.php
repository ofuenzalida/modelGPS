<?php

    namespace App\Models\Bsa\MariaDb\Traccar;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class UserDeviceModel
     *
     * @property int $userId
     * @property int $deviceId
     * @property int $read
     * @property int $write
     *
     * @package App\Models\Bsa\MariaDb\Traccar
     */
    class UserDeviceModel extends Model
    {
        protected $connection   = 'mysql_bsa_traccar';
        protected $table        = 'user_device';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'userId'   => 'int',
            'deviceId' => 'int',
            'read'     => 'int',
            'write'    => 'int',
        ];

        protected $fillable = [
            'userId',
            'deviceId',
            'read',
            'write',
        ];
    }
