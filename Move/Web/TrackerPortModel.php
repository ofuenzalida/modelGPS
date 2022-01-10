<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\TrackerPortModel as BaseTrackerPortModel;

    class TrackerPortModel extends BaseTrackerPortModel
    {
        protected $fillable = [
            'active',
            'name',
            'extra',
        ];
    }
