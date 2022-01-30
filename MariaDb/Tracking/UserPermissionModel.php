<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class UserPermissionModel
     *
     * @property int    $user_id
     * @property string $name
     * @property bool   $view
     * @property bool   $edit
     * @property bool   $remove
     *
     * @property User   $user
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class UserPermissionModel extends Model
    {
        protected $connection   = 'mysql_bsa_tracking';
        protected $table        = 'user_permissions';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'user_id' => 'int',
            'view'    => 'bool',
            'edit'    => 'bool',
            'remove'  => 'bool',
        ];

        protected $fillable = [
            'user_id',
            'name',
            'view',
            'edit',
            'remove',
        ];

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }
    }
