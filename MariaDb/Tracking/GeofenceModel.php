<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class GeofenceModel
     *
     * @property int                           $id
     * @property int|null                      $user_id
     * @property int|null                      $group_id
     * @property bool                          $active
     * @property string                        $name
     * @property string                        $coordinates
     * @property polygon|null                  $polygon
     * @property string                        $polygon_color
     * @property Carbon                        $created_at
     * @property Carbon                        $updated_at
     * @property string                        $polygon_color_border
     * @property string                        $polygon_color_tag
     * @property string|null                   $type
     * @property float|null                    $radius
     * @property string|null                   $center
     *
     * @property GeofenceGroup|null            $geofence_group
     * @property User|null                     $user
     * @property Collection|Alert[]            $alerts
     * @property AlertZone                     $alert_zone
     * @property Collection|Event[]            $events
     * @property Collection|PositionGeofence[] $position_geofences
     * @property Collection|Report[]           $reports
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class GeofenceModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'geofences';

        protected $casts = [
            'user_id'  => 'int',
            'group_id' => 'int',
            'active'   => 'bool',
            'polygon'  => 'polygon',
            'radius'   => 'float',
        ];

        protected $fillable = [
//            'user_id',
//            'group_id',
//            'active',
//            'name',
//            'coordinates',
//            'polygon',
//            'polygon_color',
//            'polygon_color_border',
//            'polygon_color_tag',
//            'type',
//            'radius',
//            'center',
        ];

        public function geofence_group()
        {
            return $this->belongsTo(GeofenceGroupModel::class, 'group_id');
        }

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }

        public function alerts()
        {
            return $this->belongsToMany(AlertModel::class);
        }

        public function alert_zone()
        {
            return $this->hasOne(AlertZoneModel::class);
        }

        public function events()
        {
            return $this->hasMany(EventModel::class);
        }

        public function position_geofences()
        {
            return $this->hasMany(PositionGeofenceModel::class);
        }

        public function reports()
        {
            return $this->belongsToMany(ReportModel::class, 'report_geofence_pivot');
        }
    }
