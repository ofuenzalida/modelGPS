<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\EventCustomTagModel as BaseEventCustomTagModel;

    class EventCustomTagModel extends BaseEventCustomTagModel
    {
        protected $fillable = [
            'event_custom_id',
            'tag',
        ];
    }
