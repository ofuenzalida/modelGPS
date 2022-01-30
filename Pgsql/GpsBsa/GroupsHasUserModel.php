<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class GroupsHasUserModel
     *
     * @property int   $groups_id
     * @property int   $users_id
     * @property int   $id
     *
     * @property Group $group
     * @property User  $user
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa
     */
    class GroupsHasUserModel extends Model
    {
        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'groups_has_users';
        public    $timestamps = FALSE;

        protected $casts = [
            'groups_id' => 'int',
            'users_id'  => 'int',
        ];

        protected $fillable = [
            'groups_id',
            'users_id',
        ];

        public function group()
        {
            return $this->belongsTo(GroupModel::class, 'groups_id');
        }

        public function user()
        {
            return $this->belongsTo(UserModel::class, 'users_id');
        }
    }
