<?php

    namespace App\Models\Bsa\MariaDb\Traccar;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class LastTransmisionModel
     *
     * @property int $name
     * @property int $uniqueId
     * @property int $device_time
     * @property int $days
     *
     * @package App\Models\Bsa\MariaDb\Traccar
     */
    class LastTransmisionModel extends Model
    {
        protected $connection   = 'mysql_bsa_traccar';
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
