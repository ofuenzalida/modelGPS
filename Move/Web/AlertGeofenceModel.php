<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\AlertGeofenceModel as BaseAlertGeofenceModel;

    class AlertGeofenceModel extends BaseAlertGeofenceModel
    {
        protected $fillable = [
            'alert_id',
            'geofence_id',
        ];
    }
