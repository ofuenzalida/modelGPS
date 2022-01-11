<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Traccar;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class UserDeviceModel
     *
     * @property int $userId
     * @property int $deviceId
     * @property int $read
     * @property int $write
     *
     * @package App\Models\Bsa\Tracking\Traccar
     */
    class UserDeviceModel extends Model
    {
        protected $connection   = 'mysql_tracking_traccar';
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
