<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ScheduleModel as BaseScheduleModel;

    class ScheduleModel extends BaseScheduleModel
    {
        protected $fillable = [
            'user_id',
            'subject_id',
            'subject_type',
            'type',
            'parameters',
            'schedule_at',
            'last_run_at',
        ];
    }
