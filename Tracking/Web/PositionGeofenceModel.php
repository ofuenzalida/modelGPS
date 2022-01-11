<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class PositionGeofenceModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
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
            return $this->belongsTo(Geofence::class);
        }
    }
