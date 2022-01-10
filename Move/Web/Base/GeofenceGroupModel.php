<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Geofence;
    use App\Models\Bsa\Move\Web\User;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class GeofenceGroupModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'geofence_groups';
        public    $timestamps = FALSE;

        protected $casts = [
            'user_id' => 'int',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function geofences()
        {
            return $this->hasMany(Geofence::class, 'group_id');
        }
    }
