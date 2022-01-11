<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\SentCommandModel as BaseSentCommandModel;

    class SentCommandModel extends BaseSentCommandModel
    {
        protected $fillable = [
            'user_id',
            'device_imei',
            'connection',
            'command',
            'parameters',
            'status',
            'actor_id',
            'actor_type',
            'response',
            'template_id',
        ];
    }
