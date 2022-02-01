<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class AlertZoneModel
     *
     * @property int      $alert_id
     * @property int      $geofence_id
     *
     * @property Alert    $alert
     * @property Geofence $geofence
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class AlertZoneModel extends Model
    {
        protected $connection   = 'mysql_bsa_tracking';
        protected $table        = 'alert_zone';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'alert_id'    => 'int',
            'geofence_id' => 'int',
        ];

        protected $fillable = [
            'alert_id',
            'geofence_id',
        ];

        public function alert()
        {
            return $this->belongsTo(AlertModel::class);
        }

        public function geofence()
        {
            return $this->belongsTo(GeofenceModel::class);
        }
    }
