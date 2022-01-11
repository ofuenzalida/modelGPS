<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class EventsQueueModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'events_queue';
        public    $timestamps = FALSE;

        protected $casts = [
            'user_id'   => 'int',
            'device_id' => 'int',
        ];
    }
