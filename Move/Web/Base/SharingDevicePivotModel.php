<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Device;
    use App\Models\Bsa\Move\Web\Sharing;
    use App\Models\Bsa\Move\Web\User;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class SharingDevicePivotModel extends Model
    {
        protected $connection   = 'mysql_bsa_move_web';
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

        public function device()
        {
            return $this->belongsTo(Device::class);
        }

        public function sharing()
        {
            return $this->belongsTo(Sharing::class);
        }

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
