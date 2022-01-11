<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class UserPermissionModel extends Model
    {
        protected $connection   = 'mysql_tracking_web';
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
            return $this->belongsTo(User::class);
        }
    }
