<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ReportDevicePivotModel as BaseReportDevicePivotModel;

    class ReportDevicePivotModel extends BaseReportDevicePivotModel
    {
        protected $fillable = [
            'report_id',
            'device_id',
        ];
    }
