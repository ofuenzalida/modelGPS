<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\AlertEventPivotModel as BaseAlertEventPivotModel;

    class AlertEventPivotModel extends BaseAlertEventPivotModel
    {
        protected $fillable = [
            'alert_id',
            'event_id',
        ];
    }
