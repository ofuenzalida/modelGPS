<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\DeviceIconModel as BaseDeviceIconModel;

    class DeviceIconModel extends BaseDeviceIconModel
    {
        protected $fillable = [
            'user_id',
            'type',
            'order',
            'width',
            'height',
            'path',
            'by_status',
        ];
    }
