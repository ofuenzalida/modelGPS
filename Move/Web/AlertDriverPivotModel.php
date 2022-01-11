<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\AlertDriverPivotModel as BaseAlertDriverPivotModel;

    class AlertDriverPivotModel extends BaseAlertDriverPivotModel
    {
        protected $fillable = [
            'alert_id',
            'driver_id',
        ];
    }
