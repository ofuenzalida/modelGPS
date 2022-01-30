<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class SharingDevicePivotModel
     *
     * @property int         $sharing_id
     * @property int         $device_id
     * @property int         $user_id
     * @property Carbon|null $expiration_date
     * @property bool|null   $active
     *
     * @property Device      $device
     * @property Sharing     $sharing
     * @property User        $user
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class SharingDevicePivotModel extends Model
    {
        protected $connection   = 'mysql_bsa_tracking';
        protected $table        = 'sharing_device_pivot';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'sharing_id' => 'int',
            'device_id'  => 'int',
            'user_id'    => 'int',
            'active'     => 'bool',
        ];

        protected $dates = [
            'expiration_date',
        ];

        protected $fillable = [
            'sharing_id',
            'device_id',
            'user_id',
            'expiration_date',
            'active',
        ];

        public function device()
        {
            return $this->belongsTo(DeviceModel::class);
        }

        public function sharing()
        {
            return $this->belongsTo(SharingModel::class);
        }

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }
    }
