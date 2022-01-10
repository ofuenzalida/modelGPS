<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\TimezonesDstModel as BaseTimezonesDstModel;

    class TimezonesDstModel extends BaseTimezonesDstModel
    {
        protected $fillable = [
            'country',
            'from_period',
            'from_time',
            'to_period',
            'to_time',
        ];
    }
