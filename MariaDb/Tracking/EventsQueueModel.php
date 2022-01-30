<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class EventsQueueModel
     *
     * @property int         $id
     * @property int         $user_id
     * @property int         $device_id
     * @property string|null $data
     * @property string|null $type
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class EventsQueueModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'events_queue';
        public    $timestamps = FALSE;

        protected $casts = [
            'user_id'   => 'int',
            'device_id' => 'int',
        ];

        protected $fillable = [
            'user_id',
            'device_id',
            'data',
            'type',
        ];
    }
