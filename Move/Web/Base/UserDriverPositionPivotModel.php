<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Device;
    use App\Models\Bsa\Move\Web\UserDriver;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class UserDriverPositionPivotModel extends Model
    {
        protected $connection   = 'mysql_bsa_move_web';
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

        public function device()
        {
            return $this->belongsTo(Device::class);
        }

        public function user_driver()
        {
            return $this->belongsTo(UserDriver::class, 'driver_id');
        }
    }
