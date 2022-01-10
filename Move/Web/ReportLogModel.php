<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ReportLogModel as BaseReportLogModel;

    class ReportLogModel extends BaseReportLogModel
    {
        protected $fillable = [
            'user_id',
            'email',
            'title',
            'type',
            'format',
            'size',
            'is_send',
            'error',
            'data',
        ];
    }
