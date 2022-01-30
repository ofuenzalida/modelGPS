<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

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
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class DeviceCameraModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'device_cameras';

        protected $casts = [
            'device_id'   => 'int',
            'show_widget' => 'bool',
        ];

        protected $hidden = [
            'ftp_password',
        ];

        protected $fillable = [
            'device_id',
            'name',
            'show_widget',
            'ftp_username',
            'ftp_password',
        ];

        public function device()
        {
            return $this->belongsTo(DeviceModel::class);
        }
    }
