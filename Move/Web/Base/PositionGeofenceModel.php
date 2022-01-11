<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Geofence;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class PositionGeofenceModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'position_geofence';
        public    $timestamps = FALSE;

        protected $casts = [
            'position_id' => 'int',
            'geofence_id' => 'int',
        ];

        public function geofence()
        {
            return $this->belongsTo(Geofence::class);
        }
    }
