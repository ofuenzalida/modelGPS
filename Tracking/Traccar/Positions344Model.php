<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Traccar;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class Positions344Model
     *
     * @property int         $id
     * @property int         $device_id
     * @property float|null  $altitude
     * @property float|null  $course
     * @property float|null  $latitude
     * @property float|null  $longitude
     * @property string|null $other
     * @property float|null  $power
     * @property float|null  $speed
     * @property Carbon|null $time
     * @property Carbon|null $device_time
     * @property Carbon|null $server_time
     * @property string|null $sensors_values
     * @property int|null    $valid
     * @property float|null  $distance
     * @property string|null $protocol
     *
     * @package App\Models\Bsa\Tracking\Traccar
     */
    class Positions344Model extends Model
    {
        protected $connection = 'mysql_tracking_traccar';
        protected $table      = 'positions_344';
        public    $timestamps = FALSE;

        protected $casts = [
            'device_id' => 'int',
            'altitude'  => 'float',
            'course'    => 'float',
            'latitude'  => 'float',
            'longitude' => 'float',
            'power'     => 'float',
            'speed'     => 'float',
            'valid'     => 'int',
            'distance'  => 'float',
        ];

        protected $dates = [
            'time',
            'device_time',
            'server_time',
        ];

        protected $fillable = [
            'device_id',
            'altitude',
            'course',
            'latitude',
            'longitude',
            'other',
            'power',
            'speed',
            'time',
            'device_time',
            'server_time',
            'sensors_values',
            'valid',
            'distance',
            'protocol',
        ];
    }
