<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ReportDevicePivotModel
     *
     * @property int    $report_id
     * @property int    $device_id
     *
     * @property Device $device
     * @property Report $report
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class ReportDevicePivotModel extends Model
    {
        protected $connection   = 'mysql_bsa_tracking';
        protected $table        = 'report_device_pivot';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'report_id' => 'int',
            'device_id' => 'int',
        ];

        protected $fillable = [
            'report_id',
            'device_id',
        ];

        public function device()
        {
            return $this->belongsTo(DeviceModel::class);
        }

        public function report()
        {
            return $this->belongsTo(ReportModel::class);
        }
    }
