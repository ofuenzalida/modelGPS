<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\DeviceExpenseTypeModel as BaseDeviceExpenseTypeModel;

    class DeviceExpenseTypeModel extends BaseDeviceExpenseTypeModel
    {
        protected $fillable = [
            'name',
        ];
    }
