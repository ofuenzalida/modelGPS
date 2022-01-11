<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class DeviceIconModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'device_icons';
        public    $timestamps = FALSE;

        protected $casts = [
            'user_id'   => 'int',
            'order'     => 'int',
            'width'     => 'float',
            'height'    => 'float',
            'by_status' => 'bool',
        ];

        protected $fillable = [
            'user_id',
            'type',
            'order',
            'width',
            'height',
            'path',
            'by_status',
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
