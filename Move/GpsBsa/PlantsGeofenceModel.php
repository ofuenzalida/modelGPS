<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class PlantsGeofenceModel
     *
     * @property int                               $id
     * @property string|null                       $name
     * @property string                            $polygon
     * @property string                            $polygon_color
     * @property string                            $polygon_color_border
     * @property string                            $polygon_color_tag
     * @property string|null                       $description
     * @property Carbon|null                       $created_at
     * @property Carbon|null                       $updated_at
     * @property string|null                       $deleted_at
     * @property int|null                          $geofences_id
     * @property int|null                          $alert_geofence_id_in
     * @property int|null                          $alert_geofence_id_out
     * @property bool|null                         $alert_geofence
     * @property int|null                          $alert_device_id
     * @property bool|null                         $alert_device
     * @property string|null                       $adress
     *
     * @property Collection|Plant[]                $plants
     * @property Collection|PlantsGeofencesAlert[] $plants_geofences_alerts
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class PlantsGeofenceModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'plants_geofences';

        protected $casts = [
            'geofences_id'          => 'int',
            'alert_geofence_id_in'  => 'int',
            'alert_geofence_id_out' => 'int',
            'alert_geofence'        => 'bool',
            'alert_device_id'       => 'int',
            'alert_device'          => 'bool',
        ];

        protected $fillable = [
            'name',
            'polygon',
            'polygon_color',
            'polygon_color_border',
            'polygon_color_tag',
            'description',
            'geofences_id',
            'alert_geofence_id_in',
            'alert_geofence_id_out',
            'alert_geofence',
            'alert_device_id',
            'alert_device',
            'adress',
        ];

        public function plants()
        {
            return $this->hasMany(PlantModel::class, 'plants_geofences_id');
        }

        public function plants_geofences_alerts()
        {
            return $this->hasMany(PlantsGeofencesAlertModel::class, 'plants_geofences_id');
        }
    }
