<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\AlertDeviceModel as BaseAlertDeviceModel;

    class AlertDeviceModel extends BaseAlertDeviceModel
    {
        protected $fillable = [
            'alert_id',
            'device_id',
        ];
    }
