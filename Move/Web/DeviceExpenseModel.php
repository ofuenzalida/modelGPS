<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\DeviceExpenseModel as BaseDeviceExpenseModel;

    class DeviceExpenseModel extends BaseDeviceExpenseModel
    {
        protected $fillable = [
            'user_id',
            'device_id',
            'type_id',
            'name',
            'quantity',
            'unit_cost',
            'supplier',
            'buyer',
            'additional',
            'date',
        ];
    }
