<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class DevicesHistoryModel
     *
     * @property int         $id
     * @property int         $id_device
     * @property string|null $imei
     * @property int|null    $fracttal_send_hours
     * @property int|null    $fracttal_send_kms
     * @property int|null    $is_active_tg20_command
     * @property string|null $purchase_lot
     * @property string|null $observations
     * @property int         $devices_id
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     * @property int         $vehicles_id
     * @property int         $devices_icons_id
     * @property string|null $description
     * @property string|null $serial
     * @property string|null $firmware
     * @property bool|null   $sensor_unload
     *
     * @property Device      $device
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class DevicesHistoryModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'devices_history';

        protected $casts = [
            'id_device'              => 'int',
            'fracttal_send_hours'    => 'int',
            'fracttal_send_kms'      => 'int',
            'is_active_tg20_command' => 'int',
            'devices_id'             => 'int',
            'vehicles_id'            => 'int',
            'devices_icons_id'       => 'int',
            'sensor_unload'          => 'bool',
        ];

        protected $fillable = [
            'id_device',
            'imei',
            'fracttal_send_hours',
            'fracttal_send_kms',
            'is_active_tg20_command',
            'purchase_lot',
            'observations',
            'devices_id',
            'vehicles_id',
            'devices_icons_id',
            'description',
            'serial',
            'firmware',
            'sensor_unload',
        ];

        public function device()
        {
            return $this->belongsTo(Device::class, 'devices_id');
        }
    }
