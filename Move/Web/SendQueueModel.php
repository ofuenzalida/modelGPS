<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\SendQueueModel as BaseSendQueueModel;

    class SendQueueModel extends BaseSendQueueModel
    {
        protected $fillable = [
            'user_id',
            'type',
            'data',
            'data_type',
            'channels',
        ];
    }
