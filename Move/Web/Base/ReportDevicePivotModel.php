<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Device;
    use App\Models\Bsa\Move\Web\Report;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class ReportDevicePivotModel extends Model
    {
        protected $connection   = 'mysql_bsa_move_web';
        protected $table        = 'report_device_pivot';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'report_id' => 'int',
            'device_id' => 'int',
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
