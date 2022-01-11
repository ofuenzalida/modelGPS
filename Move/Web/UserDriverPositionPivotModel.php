<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\UserDriverPositionPivotModel as BaseUserDriverPositionPivotModel;

    class UserDriverPositionPivotModel extends BaseUserDriverPositionPivotModel
    {
        protected $fillable = [
            'device_id',
            'driver_id',
            'date',
        ];
    }
