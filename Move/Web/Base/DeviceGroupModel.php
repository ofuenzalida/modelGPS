<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\User;
    use App\Models\Bsa\Move\Web\UserDevicePivot;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class DeviceGroupModel
     *
     * @property int             $id
     * @property int             $user_id
     * @property string          $title
     *
     * @property User            $user
     * @property UserDevicePivot $user_device_pivot
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class DeviceGroupModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'device_groups';
        public    $timestamps = FALSE;

        protected $casts = [
            'user_id' => 'int',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function user_device_pivot()
        {
            return $this->hasOne(UserDevicePivot::class, 'group_id');
        }
    }
