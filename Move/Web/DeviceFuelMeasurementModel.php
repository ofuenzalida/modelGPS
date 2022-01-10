<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\DeviceFuelMeasurementModel as BaseDeviceFuelMeasurementModel;

    class DeviceFuelMeasurementModel extends BaseDeviceFuelMeasurementModel
    {
        protected $fillable = [
            'title',
            'fuel_title',
            'distance_title',
            'lang',
        ];
    }
