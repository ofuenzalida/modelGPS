<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\GeofenceModel as BaseGeofenceModel;

    class GeofenceModel extends BaseGeofenceModel
    {
        protected $fillable = [
            'user_id',
            'group_id',
            'active',
            'name',
            'coordinates',
            'polygon',
            'polygon_color',
            'polygon_color_border',
            'polygon_color_tag',
            'type',
            'radius',
            'center',
        ];
    }
