<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ReportGeofencePivotModel
     *
     * @property int      $report_id
     * @property int      $geofence_id
     *
     * @property Geofence $geofence
     * @property Report   $report
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class ReportGeofencePivotModel extends Model
    {
        protected $connection   = 'mysql_tracking_web';
        protected $table        = 'report_geofence_pivot';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'report_id'   => 'int',
            'geofence_id' => 'int',
        ];

        protected $fillable = [
            'report_id',
            'geofence_id',
        ];

        public function geofence()
        {
            return $this->belongsTo(Geofence::class);
        }

        public function report()
        {
            return $this->belongsTo(Report::class);
        }
    }
