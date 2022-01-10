<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Device;
    use App\Models\Bsa\Move\Web\User;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class DeviceIconModel
     *
     * @property int                 $id
     * @property int|null            $user_id
     * @property string              $type
     * @property int|null            $order
     * @property float               $width
     * @property float               $height
     * @property string              $path
     * @property bool                $by_status
     *
     * @property User|null           $user
     * @property Collection|Device[] $devices
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class DeviceIconModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'device_icons';
        public    $timestamps = FALSE;

        protected $casts = [
            'user_id'   => 'int',
            'order'     => 'int',
            'width'     => 'float',
            'height'    => 'float',
            'by_status' => 'bool',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function devices()
        {
            return $this->hasMany(Device::class, 'icon_id');
        }
    }
