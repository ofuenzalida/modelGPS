<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Base;

    use App\Models\Bsa\Move\GpsBsa\DevicesHasAlert;
    use App\Models\Bsa\Move\GpsBsa\DevicesHistory;
    use App\Models\Bsa\Move\GpsBsa\DevicesIcon;
    use App\Models\Bsa\Move\GpsBsa\Simcard;
    use App\Models\Bsa\Move\GpsBsa\Vehicle;
    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class DeviceModel
     *
     * @property int                          $id
     * @property int                          $id_device
     * @property string|null                  $imei
     * @property int|null                     $fracttal_send_hours
     * @property int|null                     $fracttal_send_kms
     * @property int|null                     $is_active_tg20_command
     * @property string|null                  $purchase_lot
     * @property string|null                  $description
     * @property int|null                     $devices_icons_id
     * @property int|null                     $vehicles_id
     * @property Carbon|null                  $created_at
     * @property Carbon|null                  $updated_at
     * @property string|null                  $deleted_at
     * @property string|null                  $serial
     * @property string|null                  $firmware
     * @property bool|null                    $sensor_unload
     *
     * @property DevicesIcon|null             $devices_icon
     * @property Vehicle|null                 $vehicle
     * @property Collection|DevicesHasAlert[] $devices_has_alerts
     * @property Collection|DevicesHistory[]  $devices_histories
     * @property Collection|Simcard[]         $simcards
     *
     * @package App\Models\Bsa\Move\GpsBsa\Base
     */
    class DeviceModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'devices';

        protected $casts = [
            'id_device'              => 'int',
            'fracttal_send_hours'    => 'int',
            'fracttal_send_kms'      => 'int',
            'is_active_tg20_command' => 'int',
            'devices_icons_id'       => 'int',
            'vehicles_id'            => 'int',
            'sensor_unload'          => 'bool',
        ];

        public function devices_icon()
        {
            return $this->belongsTo(DevicesIcon::class, 'devices_icons_id');
        }

        public function vehicle()
        {
            return $this->belongsTo(Vehicle::class, 'vehicles_id');
        }

        public function devices_has_alerts()
        {
            return $this->hasMany(DevicesHasAlert::class, 'devices_id');
        }

        public function devices_histories()
        {
            return $this->hasMany(DevicesHistory::class, 'devices_id');
        }

        public function simcards()
        {
            return $this->hasMany(Simcard::class, 'devices_id');
        }
    }
