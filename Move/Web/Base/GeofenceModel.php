<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Alert;
    use App\Models\Bsa\Move\Web\AlertZone;
    use App\Models\Bsa\Move\Web\Event;
    use App\Models\Bsa\Move\Web\GeofenceGroup;
    use App\Models\Bsa\Move\Web\PositionGeofence;
    use App\Models\Bsa\Move\Web\Report;
    use App\Models\Bsa\Move\Web\User;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class GeofenceModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'geofences';

        protected $casts = [
            'user_id'  => 'int',
            'group_id' => 'int',
            'active'   => 'bool',
            'polygon'  => 'polygon',
            'radius'   => 'float',
        ];

        public function geofence_group()
        {
            return $this->belongsTo(GeofenceGroup::class, 'group_id');
        }

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function alerts()
        {
            return $this->belongsToMany(Alert::class);
        }

        public function alert_zone()
        {
            return $this->hasOne(AlertZone::class);
        }

        public function events()
        {
            return $this->hasMany(Event::class);
        }

        public function position_geofences()
        {
            return $this->hasMany(PositionGeofence::class);
        }

        public function reports()
        {
            return $this->belongsToMany(Report::class, 'report_geofence_pivot');
        }
    }
