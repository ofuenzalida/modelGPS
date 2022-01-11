<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Traccar;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class LastTransmisionModel
     *
     * @property int $name
     * @property int $uniqueId
     * @property int $device_time
     * @property int $days
     *
     * @package App\Models\Bsa\Tracking\Traccar
     */
    class LastTransmisionModel extends Model
    {
        protected $connection   = 'mysql_tracking_traccar';
        protected $table        = 'last_transmisions';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'name'        => 'int',
            'uniqueId'    => 'int',
            'device_time' => 'int',
            'days'        => 'int',
        ];

        protected $fillable = [
            'name',
            'uniqueId',
            'device_time',
            'days',
        ];
    }
