<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Report;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class VehicleLimitSpeedModel
     *
     * @property int                        $id
     * @property int|null                   $tickets_id
     * @property int|null                   $vehicles_id
     * @property int|null                   $plants_id
     * @property int|null                   $drivers_id
     * @property int|null                   $state
     * @property int                        $rpm
     * @property string|null                $latitude
     * @property string|null                $longitude
     * @property float|null                 $speed
     * @property float|null                 $course
     * @property int|null                   $odometer
     * @property int|null                   $horometer
     * @property int|null                   $assgn_plant_code
     * @property int|null                   $device_id
     * @property Carbon|null                $device_time_local
     * @property Carbon|null                $device_time
     * @property float|null                 $power_gps
     * @property float|null                 $power_truck
     * @property Carbon|null                $created_at
     * @property Carbon|null                $updated_at
     * @property string|null                $deleted_at
     *
     * @property VehicleWorkshopTicket|null $vehicle_workshop_ticket
     *
     * @package App\Models\Bsa\Move\GpsBsa\Report
     */
    class VehicleLimitSpeedModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa_report';
        protected $table      = 'vehicle_limit_speed';

        protected $casts = [
            'tickets_id'       => 'int',
            'vehicles_id'      => 'int',
            'plants_id'        => 'int',
            'drivers_id'       => 'int',
            'state'            => 'int',
            'rpm'              => 'int',
            'speed'            => 'float',
            'course'           => 'float',
            'odometer'         => 'int',
            'horometer'        => 'int',
            'assgn_plant_code' => 'int',
            'device_id'        => 'int',
            'power_gps'        => 'float',
            'power_truck'      => 'float',
        ];

        protected $dates = [
            'device_time_local',
            'device_time',
        ];

        protected $fillable = [
            'tickets_id',
            'vehicles_id',
            'plants_id',
            'drivers_id',
            'state',
            'rpm',
            'latitude',
            'longitude',
            'speed',
            'course',
            'odometer',
            'horometer',
            'assgn_plant_code',
            'device_id',
            'device_time_local',
            'device_time',
            'power_gps',
            'power_truck',
        ];

        public function vehicle_workshop_ticket()
        {
            return $this->belongsTo(VehicleWorkshopTicketModel::class, 'drivers_id');
        }
    }
