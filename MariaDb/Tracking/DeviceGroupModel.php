<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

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
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class DeviceGroupModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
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
            return $this->belongsTo(UserModel::class);
        }

        public function user_device_pivot()
        {
            return $this->hasOne(UserDevicePivotModel::class, 'group_id');
        }
    }
