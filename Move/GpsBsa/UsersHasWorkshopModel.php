<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class UsersHasWorkshopModel
     *
     * @property int      $users_id
     * @property int      $workshops_id
     * @property int      $id
     *
     * @property User     $user
     * @property Workshop $workshop
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class UsersHasWorkshopModel extends Model
    {
        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'users_has_workshops';
        public    $timestamps = FALSE;

        protected $casts = [
            'users_id'     => 'int',
            'workshops_id' => 'int',
        ];

        protected $fillable = [
            'users_id',
            'workshops_id',
        ];

        public function user()
        {
            return $this->belongsTo(UserModel::class, 'users_id');
        }

        public function workshop()
        {
            return $this->belongsTo(WorkshopModel::class, 'workshops_id');
        }
    }
