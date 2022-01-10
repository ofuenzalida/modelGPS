<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\DeviceServiceModel as BaseDeviceServiceModel;

    class DeviceServiceModel extends BaseDeviceServiceModel
    {
        protected $fillable = [
            'user_id',
            'device_id',
            'name',
            'expiration_by',
            'interval',
            'last_service',
            'trigger_event_left',
            'renew_after_expiration',
            'expires',
            'expires_date',
            'remind',
            'remind_date',
            'event_sent',
            'expired',
            'email',
            'mobile_phone',
            'description',
        ];
    }
