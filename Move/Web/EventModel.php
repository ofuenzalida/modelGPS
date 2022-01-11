<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\EventModel as BaseEventModel;

    class EventModel extends BaseEventModel
    {
        protected $fillable = [
            'user_id',
            'device_id',
            'geofence_id',
            'position_id',
            'alert_id',
            'type',
            'message',
            'address',
            'altitude',
            'course',
            'latitude',
            'longitude',
            'power',
            'speed',
            'time',
            'deleted',
            'additional',
        ];
    }
