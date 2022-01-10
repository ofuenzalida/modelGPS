<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\AlertZoneModel as BaseAlertZoneModel;

    class AlertZoneModel extends BaseAlertZoneModel
    {
        protected $fillable = [
            'alert_id',
            'geofence_id',
        ];
    }
