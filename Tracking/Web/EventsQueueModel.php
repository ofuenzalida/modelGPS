<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class EventsQueueModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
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
