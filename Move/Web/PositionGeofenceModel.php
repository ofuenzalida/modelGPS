<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\PositionGeofenceModel as BasePositionGeofenceModel;

    class PositionGeofenceModel extends BasePositionGeofenceModel
    {
        protected $fillable = [
            'position_id',
            'geofence_id',
        ];
    }
