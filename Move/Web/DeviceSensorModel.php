<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\DeviceSensorModel as BaseDeviceSensorModel;

    class DeviceSensorModel extends BaseDeviceSensorModel
    {
        protected $fillable = [
            'user_id',
            'device_id',
            'name',
            'type',
            'tag_name',
            'add_to_history',
            'on_value',
            'off_value',
            'shown_value_by',
            'fuel_tank_name',
            'full_tank',
            'full_tank_value',
            'min_value',
            'max_value',
            'formula',
            'odometer_value_by',
            'odometer_value',
            'odometer_value_unit',
            'temperature_max',
            'temperature_max_value',
            'temperature_min',
            'temperature_min_value',
            'value',
            'value_formula',
            'show_in_popup',
            'unit_of_measurement',
            'on_tag_value',
            'off_tag_value',
            'on_type',
            'off_type',
            'calibrations',
            'skip_calibration',
        ];
    }
