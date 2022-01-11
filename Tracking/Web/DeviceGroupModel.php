<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class DeviceGroupModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'device_groups';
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
            return $this->belongsTo(User::class);
        }

        public function user_device_pivot()
        {
            return $this->hasOne(UserDevicePivot::class, 'group_id');
        }
    }
