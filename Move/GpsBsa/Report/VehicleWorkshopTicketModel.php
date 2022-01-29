<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Report;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class VehicleWorkshopTicketModel
     *
     * @property int                        $id
     * @property int|null                   $vehicles_id
     * @property int|null                   $workshops_id
     * @property int|null                   $origin_plants_id
     * @property int|null                   $plants_id
     * @property int|null                   $drivers_id
     * @property int|null                   $tickets_id
     * @property string|null                $latitude
     * @property string|null                $longitude
     * @property Carbon|null                $device_time_local
     * @property Carbon|null                $created_at
     * @property Carbon|null                $updated_at
     * @property string|null                $deleted_at
     *
     * @property VehicleWorkshopTicket|null $vehicle_workshop_ticket
     *
     * @package App\Models\Bsa\Move\GpsBsa\Report
     */
    class VehicleWorkshopTicketModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa_report';
        protected $table      = 'vehicle_workshop_ticket';

        protected $casts = [
            'vehicles_id'      => 'int',
            'workshops_id'     => 'int',
            'origin_plants_id' => 'int',
            'plants_id'        => 'int',
            'drivers_id'       => 'int',
            'tickets_id'       => 'int',
        ];

        protected $dates = [
            'device_time_local',
        ];

        protected $fillable = [
            'vehicles_id',
            'workshops_id',
            'origin_plants_id',
            'plants_id',
            'drivers_id',
            'tickets_id',
            'latitude',
            'longitude',
            'device_time_local',
        ];

        public function vehicle_workshop_ticket()
        {
            return $this->belongsTo(VehicleWorkshopTicketModel::class, 'tickets_id');
        }
    }
