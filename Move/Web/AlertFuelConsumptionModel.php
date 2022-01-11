<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\AlertFuelConsumptionModel as BaseAlertFuelConsumptionModel;

    class AlertFuelConsumptionModel extends BaseAlertFuelConsumptionModel
    {
        protected $fillable = [
            'alert_id',
            'quantity',
            'fuel_type',
            'from',
            'to',
            'done',
        ];
    }
