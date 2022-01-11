<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class ReportDevicePivotModel extends Model
    {
        protected $connection   = 'mysql_tracking_web';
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
            return $this->belongsTo(Device::class);
        }

        public function report()
        {
            return $this->belongsTo(Report::class);
        }
    }
