<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class EventsLogModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'events_log';
        public    $timestamps = FALSE;

        protected $casts = [
            'object_id' => 'int',
        ];

        protected $dates = [
            'time',
        ];

        protected $fillable = [
            'object_id',
            'object_type',
            'type',
            'time',
        ];
    }
