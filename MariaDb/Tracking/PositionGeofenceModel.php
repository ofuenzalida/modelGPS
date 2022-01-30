<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class PositionGeofenceModel
     *
     * @property int      $id
     * @property int      $position_id
     * @property int      $geofence_id
     *
     * @property Geofence $geofence
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class PositionGeofenceModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'position_geofence';
        public    $timestamps = FALSE;

        protected $casts = [
            'position_id' => 'int',
            'geofence_id' => 'int',
        ];

        protected $fillable = [
            'position_id',
            'geofence_id',
        ];

        public function geofence()
        {
            return $this->belongsTo(GeofenceModel::class);
        }
    }
