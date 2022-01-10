<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\EventsLogModel as BaseEventsLogModel;

    class EventsLogModel extends BaseEventsLogModel
    {
        protected $fillable = [
            'object_id',
            'object_type',
            'type',
            'time',
        ];
    }
