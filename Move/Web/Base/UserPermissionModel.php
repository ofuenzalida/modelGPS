<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\User;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class UserPermissionModel extends Model
    {
        protected $connection   = 'mysql_bsa_move_web';
        protected $table        = 'user_permissions';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'user_id' => 'int',
            'view'    => 'bool',
            'edit'    => 'bool',
            'remove'  => 'bool',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
