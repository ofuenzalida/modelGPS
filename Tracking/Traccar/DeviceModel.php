<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Traccar;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class DeviceModel
     *
     * @property int         $id
     * @property string|null $name
     * @property string|null $uniqueId
     * @property int|null    $latestPosition_id
     * @property float|null  $lastValidLatitude
     * @property float|null  $lastValidLongitude
     * @property string|null $other
     * @property float|null  $speed
     * @property Carbon|null $time
     * @property Carbon|null $device_time
     * @property Carbon|null $server_time
     * @property Carbon|null $ack_time
     * @property float|null  $altitude
     * @property float|null  $course
     * @property float|null  $power
     * @property string|null $address
     * @property string|null $protocol
     * @property string|null $latest_positions
     * @property Carbon|null $moved_at
     * @property Carbon|null $stoped_at
     * @property Carbon|null $engine_on_at
     * @property Carbon|null $engine_off_at
     *
     * @package App\Models\Bsa\Tracking\Traccar
     */
    class DeviceModel extends Model
    {
        protected $connection = 'mysql_tracking_traccar';
        protected $table      = 'devices';
        public    $timestamps = FALSE;

        protected $casts = [
            'latestPosition_id'  => 'int',
            'lastValidLatitude'  => 'float',
            'lastValidLongitude' => 'float',
            'speed'              => 'float',
            'altitude'           => 'float',
            'course'             => 'float',
            'power'              => 'float',
        ];

        protected $dates = [
            'time',
            'device_time',
            'server_time',
            'ack_time',
            'moved_at',
            'stoped_at',
            'engine_on_at',
            'engine_off_at',
        ];

        protected $fillable = [
            'name',
            'uniqueId',
            'latestPosition_id',
            'lastValidLatitude',
            'lastValidLongitude',
            'other',
            'speed',
            'time',
            'device_time',
            'server_time',
            'ack_time',
            'altitude',
            'course',
            'power',
            'address',
            'protocol',
            'latest_positions',
            'moved_at',
            'stoped_at',
            'engine_on_at',
            'engine_off_at',
        ];
    }
