<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\SharingDevicePivotModel as BaseSharingDevicePivotModel;

    class SharingDevicePivotModel extends BaseSharingDevicePivotModel
    {
        protected $fillable = [
            'sharing_id',
            'device_id',
            'user_id',
            'expiration_date',
            'active',
        ];
    }
