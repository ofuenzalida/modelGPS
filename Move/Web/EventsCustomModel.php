<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\EventsCustomModel as BaseEventsCustomModel;

    class EventsCustomModel extends BaseEventsCustomModel
    {
        protected $fillable = [
            'user_id',
            'protocol',
            'conditions',
            'message',
            'always',
        ];
    }
