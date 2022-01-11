<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class AlertsGeofenceModel
     *
     * @property int          $id
     * @property string       $polygon
     * @property string       $polygon_color
     * @property string       $polygon_color_border
     * @property string       $polygon_color_tag
     * @property int          $active
     * @property int          $alerts_id
     * @property Carbon|null  $created_at
     * @property Carbon|null  $updated_at
     * @property string|null  $deleted_at
     *
     * @property DevicesAlert $devices_alert
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class AlertsGeofenceModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'alerts_geofences';

        protected $casts = [
            'active'    => 'int',
            'alerts_id' => 'int',
        ];

        protected $fillable = [
            'polygon',
            'polygon_color',
            'polygon_color_border',
            'polygon_color_tag',
            'active',
            'alerts_id',
        ];

        public function devices_alert()
        {
            return $this->belongsTo(DevicesAlert::class, 'alerts_id');
        }
    }
