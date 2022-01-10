<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\SensorGroupModel as BaseSensorGroupModel;

    class SensorGroupModel extends BaseSensorGroupModel
    {
        protected $fillable = [
            'title',
            'count',
        ];
    }
