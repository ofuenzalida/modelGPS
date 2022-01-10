<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\DeviceModel as BaseDeviceModel;
    use DB;

    class DeviceModel extends BaseDeviceModel
    {
        protected $fillable = [
            'user_id',
            'current_driver_id',
            'timezone_id',
            'traccar_device_id',
            'icon_id',
            'icon_colors',
            'active',
            'deleted',
            'name',
            'imei',
            'fuel_measurement_id',
            'fuel_quantity',
            'fuel_price',
            'fuel_per_km',
            'sim_number',
            'device_model',
            'plate_number',
            'vin',
            'registration_number',
            'object_owner',
            'additional_notes',
            'expiration_date',
            'sim_expiration_date',
            'sim_activation_date',
            'installation_date',
            'tail_color',
            'tail_length',
            'engine_hours',
            'detect_engine',
            'min_moving_speed',
            'min_fuel_fillings',
            'min_fuel_thefts',
            'snap_to_road',
            'gprs_templates_only',
            'valid_by_avg_speed',
            'parameters',
            'currents',
            'forward',
            'fracttal_send_kms',
            'fracttal_send_hours',
            'truck_code',
            'is_active_tg20_command',
        ];


    }
