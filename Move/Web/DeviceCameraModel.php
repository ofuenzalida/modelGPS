<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\DeviceCameraModel as BaseDeviceCameraModel;

    class DeviceCameraModel extends BaseDeviceCameraModel
    {
        protected $hidden = [
            'ftp_password',
        ];

        protected $fillable = [
            'device_id',
            'name',
            'show_widget',
            'ftp_username',
            'ftp_password',
        ];
    }
