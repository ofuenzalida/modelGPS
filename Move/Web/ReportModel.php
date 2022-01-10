<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ReportModel as BaseReportModel;

    class ReportModel extends BaseReportModel
    {
        protected $fillable = [
            'user_id',
            'title',
            'type',
            'format',
            'show_addresses',
            'zones_instead',
            'stops',
            'speed_limit',
            'daily',
            'daily_time',
            'weekly',
            'weekly_time',
            'email',
            'weekly_email_sent',
            'daily_email_sent',
            'from_format',
            'to_format',
            'parameters',
            'metas',
            'attempts',
        ];
    }
