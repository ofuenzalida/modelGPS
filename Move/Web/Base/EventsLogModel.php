<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class EventsLogModel
     *
     * @property int    $id
     * @property int    $object_id
     * @property string $object_type
     * @property string $type
     * @property Carbon $time
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class EventsLogModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'events_log';
        public    $timestamps = FALSE;

        protected $casts = [
            'object_id' => 'int',
        ];

        protected $dates = [
            'time',
        ];
    }
