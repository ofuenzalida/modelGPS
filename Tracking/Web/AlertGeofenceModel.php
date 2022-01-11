<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class AlertGeofenceModel
     *
     * @property int      $alert_id
     * @property int      $geofence_id
     *
     * @property Alert    $alert
     * @property Geofence $geofence
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class AlertGeofenceModel extends Model
    {
        protected $connection   = 'mysql_tracking_web';
        protected $table        = 'alert_geofence';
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
            return $this->belongsTo(Alert::class);
        }

        public function geofence()
        {
            return $this->belongsTo(Geofence::class);
        }
    }
