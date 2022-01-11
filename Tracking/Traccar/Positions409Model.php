<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Traccar;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class Positions409Model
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
     * @property int|null    $odometer
     * @property int|null    $horometer
     * @property bool|null   $ignition
     * @property int|null    $engine_temp
     * @property int|null    $fuel_level
     * @property int|null    $rpm
     * @property float|null  $power_gps
     * @property float|null  $power_truck
     * @property int|null    $sensor_download
     *
     * @package App\Models\Bsa\Tracking\Traccar
     */
    class Positions409Model extends Model
    {
        protected $connection = 'mysql_tracking_traccar';
        protected $table      = 'positions_409';
        public    $timestamps = FALSE;

        protected $casts = [
            'device_id'       => 'int',
            'altitude'        => 'float',
            'course'          => 'float',
            'latitude'        => 'float',
            'longitude'       => 'float',
            'power'           => 'float',
            'speed'           => 'float',
            'valid'           => 'int',
            'distance'        => 'float',
            'odometer'        => 'int',
            'horometer'       => 'int',
            'ignition'        => 'bool',
            'engine_temp'     => 'int',
            'fuel_level'      => 'int',
            'rpm'             => 'int',
            'power_gps'       => 'float',
            'power_truck'     => 'float',
            'sensor_download' => 'int',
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
            'odometer',
            'horometer',
            'ignition',
            'engine_temp',
            'fuel_level',
            'rpm',
            'power_gps',
            'power_truck',
            'sensor_download',
        ];
    }
