<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\UserDevicePivotModel as BaseUserDevicePivotModel;

    class UserDevicePivotModel extends BaseUserDevicePivotModel
    {
        protected $fillable = [
            'user_id',
            'device_id',
            'group_id',
            'current_driver_id',
            'active',
            'current_geofences',
            'current_events',
            'timezone_id',
        ];
    }
