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
     * Class WorkshopModel
     *
     * @property int               $id
     * @property string            $code
     * @property string            $name
     * @property string|null       $description
     * @property int               $workshops_geofences_id
     * @property Carbon|null       $created_at
     * @property Carbon|null       $updated_at
     * @property string|null       $deleted_at
     *
     * @property WorkshopsGeofence $workshops_geofence
     * @property Collection|User[] $users
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class WorkshopModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'workshops';

        protected $casts = [
            'workshops_geofences_id' => 'int',
        ];

        protected $fillable = [
            'code',
            'name',
            'description',
            'workshops_geofences_id',
        ];

        public function workshops_geofence()
        {
            return $this->belongsTo(WorkshopsGeofenceModel::class, 'workshops_geofences_id');
        }

        public function users()
        {
            return $this->belongsToMany(UserModel::class, 'users_has_workshops', 'workshops_id', 'users_id')
                        ->withPivot('id');
        }
    }
