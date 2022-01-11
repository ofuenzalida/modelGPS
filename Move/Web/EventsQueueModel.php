<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\EventsQueueModel as BaseEventsQueueModel;

    class EventsQueueModel extends BaseEventsQueueModel
    {
        protected $fillable = [
            'user_id',
            'device_id',
            'data',
            'type',
        ];
    }
