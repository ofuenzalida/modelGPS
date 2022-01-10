<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\TimezoneModel as BaseTimezoneModel;

    class TimezoneModel extends BaseTimezoneModel
    {
        protected $fillable = [
            'order',
            'title',
            'zone',
            'prefix',
            'time',
        ];
    }
