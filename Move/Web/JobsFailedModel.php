<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\JobsFailedModel as BaseJobsFailedModel;

    class JobsFailedModel extends BaseJobsFailedModel
    {
        protected $fillable = [
            'connection',
            'queue',
            'payload',
            'failed_at',
        ];
    }
