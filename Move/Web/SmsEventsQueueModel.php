<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\SmsEventsQueueModel as BaseSmsEventsQueueModel;

    class SmsEventsQueueModel extends BaseSmsEventsQueueModel
    {
        protected $fillable = [
            'user_id',
            'phone',
            'message',
        ];
    }
