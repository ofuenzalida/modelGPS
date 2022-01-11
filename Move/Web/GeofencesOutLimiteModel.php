<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\GeofencesOutLimiteModel as BaseGeofencesOutLimiteModel;

    class GeofencesOutLimiteModel extends BaseGeofencesOutLimiteModel
    {
        protected $fillable = [
            'num_guia',
            'truck_code',
            'plant_code',
            'out_zone',
            'latitude',
            'longitude',
            'address',
            'work_address',
            'guide_date',
            'work_commune',
        ];
    }
