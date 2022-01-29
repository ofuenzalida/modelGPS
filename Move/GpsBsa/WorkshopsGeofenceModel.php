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
     * Class WorkshopsGeofenceModel
     *
     * @property int                         $id
     * @property string                      $polygon
     * @property string                      $polygon_color
     * @property string                      $polygon_color_border
     * @property string                      $polygon_color_tag
     * @property Carbon|null                 $created_at
     * @property Carbon|null                 $updated_at
     * @property string|null                 $deleted_at
     *
     * @property Collection|Workshop[]       $workshops
     * @property Collection|WorkshopsAlert[] $workshops_alerts
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class WorkshopsGeofenceModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'workshops_geofences';

        protected $fillable = [
            'polygon',
            'polygon_color',
            'polygon_color_border',
            'polygon_color_tag',
        ];

        public function workshops()
        {
            return $this->hasMany(WorkshopModel::class, 'workshops_geofences_id');
        }

        public function workshops_alerts()
        {
            return $this->hasMany(WorkshopsAlertModel::class, 'workshops_geofences_id');
        }
    }
