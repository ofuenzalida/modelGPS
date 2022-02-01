<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class UserDriverPositionPivotModel
     *
     * @property int         $device_id
     * @property int         $driver_id
     * @property Carbon|null $date
     *
     * @property Device      $device
     * @property UserDriver  $user_driver
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class UserDriverPositionPivotModel extends Model
    {
        protected $connection   = 'mysql_bsa_tracking';
        protected $table        = 'user_driver_position_pivot';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'device_id' => 'int',
            'driver_id' => 'int',
        ];

        protected $dates = [
            'date',
        ];

        protected $fillable = [
            'device_id',
            'driver_id',
            'date',
        ];

        public function device()
        {
            return $this->belongsTo(DeviceModel::class);
        }

        public function user_driver()
        {
            return $this->belongsTo(UserDriverModel::class, 'driver_id');
        }
    }
