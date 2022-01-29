<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class PlantsHasUserModel
     *
     * @property int       $id
     * @property int       $plants_id
     * @property int       $users_id
     * @property bool|null $view_vehicle
     * @property bool|null $view_geofence
     *
     * @property Plant     $plant
     * @property User      $user
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class PlantsHasUserModel extends Model
    {
        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'plants_has_users';
        public    $timestamps = FALSE;

        protected $casts = [
            'plants_id'     => 'int',
            'users_id'      => 'int',
            'view_vehicle'  => 'bool',
            'view_geofence' => 'bool',
        ];

        protected $fillable = [
            'plants_id',
            'users_id',
            'view_vehicle',
            'view_geofence',
        ];

        public function plant()
        {
            return $this->belongsTo(PlantModel::class, 'plants_id');
        }

        public function user()
        {
            return $this->belongsTo(UserModel::class, 'users_id');
        }
    }
