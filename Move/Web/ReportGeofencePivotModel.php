<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ReportGeofencePivotModel as BaseReportGeofencePivotModel;

    class ReportGeofencePivotModel extends BaseReportGeofencePivotModel
    {
        protected $fillable = [
            'report_id',
            'geofence_id',
        ];
    }
