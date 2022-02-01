<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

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
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class ReportGeofencePivotModel extends Model
    {
        protected $connection   = 'mysql_bsa_tracking';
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
            return $this->belongsTo(GeofenceModel::class);
        }

        public function report()
        {
            return $this->belongsTo(ReportModel::class);
        }
    }
