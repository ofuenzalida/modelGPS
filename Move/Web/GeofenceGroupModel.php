<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\GeofenceGroupModel as BaseGeofenceGroupModel;

    class GeofenceGroupModel extends BaseGeofenceGroupModel
    {
        protected $fillable = [
            'user_id',
            'title',
        ];
    }
