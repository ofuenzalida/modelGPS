<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Report;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class VehicleWithoutSignalModel
     *
     * @property int                        $id
     * @property int|null                   $tickets_id
     * @property int|null                   $vehicles_id
     * @property int|null                   $plants_id
     * @property int|null                   $drivers_id
     * @property int|null                   $rpm
     * @property string|null                $latitude
     * @property string|null                $longitude
     * @property float|null                 $speed
     * @property int|null                   $odometer
     * @property int|null                   $horometer
     * @property int|null                   $device_id
     * @property Carbon|null                $device_time_local
     * @property float|null                 $power_gps
     * @property float|null                 $power_truck
     * @property bool|null                  $transmit
     * @property bool|null                  $failure
     * @property bool|null                  $transmit_5min
     * @property Carbon|null                $created_at
     * @property Carbon|null                $updated_at
     * @property string|null                $deleted_at
     *
     * @property VehicleWorkshopTicket|null $vehicle_workshop_ticket
     *
     * @package App\Models\Bsa\Move\GpsBsa\Report
     */
    class VehicleWithoutSignalModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa_report';
        protected $table      = 'vehicle_without_signal';

        protected $casts = [
            'tickets_id'    => 'int',
            'vehicles_id'   => 'int',
            'plants_id'     => 'int',
            'drivers_id'    => 'int',
            'rpm'           => 'int',
            'speed'         => 'float',
            'odometer'      => 'int',
            'horometer'     => 'int',
            'device_id'     => 'int',
            'power_gps'     => 'float',
            'power_truck'   => 'float',
            'transmit'      => 'bool',
            'failure'       => 'bool',
            'transmit_5min' => 'bool',
        ];

        protected $dates = [
            'device_time_local',
        ];

        protected $fillable = [
            'tickets_id',
            'vehicles_id',
            'plants_id',
            'drivers_id',
            'rpm',
            'latitude',
            'longitude',
            'speed',
            'odometer',
            'horometer',
            'device_id',
            'device_time_local',
            'power_gps',
            'power_truck',
            'transmit',
            'failure',
            'transmit_5min',
        ];

        public function vehicle_workshop_ticket()
        {
            return $this->belongsTo(VehicleWorkshopTicketModel::class, 'drivers_id');
        }
    }
