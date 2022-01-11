<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class AlertsTypeModel
     *
     * @property int                               $id
     * @property string                            $name
     * @property string|null                       $description
     * @property Carbon|null                       $created_at
     * @property Carbon|null                       $updated_at
     * @property string|null                       $deleted_at
     *
     * @property Collection|PlantsGeofencesAlert[] $plants_geofences_alerts
     * @property Collection|DevicesAlert[]         $devices_alerts
     * @property Collection|WorkshopsAlert[]       $workshops_alerts
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class AlertsTypeModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'alerts_type';

        protected $fillable = [
            'name',
            'description',
        ];

        public function plants_geofences_alerts()
        {
            return $this->hasMany(PlantsGeofencesAlert::class);
        }

        public function devices_alerts()
        {
            return $this->hasMany(DevicesAlert::class);
        }

        public function workshops_alerts()
        {
            return $this->hasMany(WorkshopsAlert::class);
        }
    }
