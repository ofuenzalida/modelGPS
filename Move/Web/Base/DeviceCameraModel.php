<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Device;
    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class DeviceCameraModel
     *
     * @property int    $id
     * @property int    $device_id
     * @property string $name
     * @property bool   $show_widget
     * @property string $ftp_username
     * @property string $ftp_password
     * @property Carbon $created_at
     * @property Carbon $updated_at
     *
     * @property Device $device
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class DeviceCameraModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'device_cameras';

        protected $casts = [
            'device_id'   => 'int',
            'show_widget' => 'bool',
        ];

        public function device()
        {
            return $this->belongsTo(Device::class);
        }
    }
