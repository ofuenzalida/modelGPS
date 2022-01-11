<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\RouteModel as BaseRouteModel;

    class RouteModel extends BaseRouteModel
    {
        protected $fillable = [
            'user_id',
            'active',
            'name',
            'coordinates',
            'polyline',
            'color',
        ];
    }
