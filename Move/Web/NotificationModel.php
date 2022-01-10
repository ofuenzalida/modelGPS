<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\NotificationModel as BaseNotificationModel;

    class NotificationModel extends BaseNotificationModel
    {
        protected $fillable = [
            'type',
            'notifiable_id',
            'notifiable_type',
            'data',
            'read_at',
        ];
    }
