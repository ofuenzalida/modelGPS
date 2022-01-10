<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\JobModel as BaseJobModel;

    class JobModel extends BaseJobModel
    {
        protected $fillable = [
            'queue',
            'payload',
            'attempts',
            'reserved',
            'reserved_at',
            'available_at',
        ];
    }
