<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class GeofenceGroupModel
     *
     * @property int                   $id
     * @property int                   $user_id
     * @property string                $title
     *
     * @property User                  $user
     * @property Collection|Geofence[] $geofences
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class GeofenceGroupModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'geofence_groups';
        public    $timestamps = FALSE;

        protected $casts = [
            'user_id' => 'int',
        ];

        protected $fillable = [
            'user_id',
            'title',
        ];

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }

        public function geofences()
        {
            return $this->hasMany(GeofenceModel::class, 'group_id');
        }
    }
