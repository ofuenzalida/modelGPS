<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\DeviceGroupModel as BaseDeviceGroupModel;

    class DeviceGroupModel extends BaseDeviceGroupModel
    {
        protected $fillable = [
            'user_id',
            'title',
        ];
    }
