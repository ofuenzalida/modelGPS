<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Report;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class StateSendFailInPlantModel
     *
     * @property int                        $id
     * @property int|null                   $tickets_id
     * @property int|null                   $vehicles_id
     * @property int|null                   $plants_id
     * @property int|null                   $drivers_id
     * @property int                        $state_latest
     * @property Carbon|null                $created_at
     * @property Carbon|null                $updated_at
     * @property string|null                $deleted_at
     *
     * @property VehicleWorkshopTicket|null $vehicle_workshop_ticket
     *
     * @package App\Models\Bsa\Move\GpsBsa\Report
     */
    class StateSendFailInPlantModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa_report';
        protected $table      = 'state_send_fail_in_plant';

        protected $casts = [
            'tickets_id'   => 'int',
            'vehicles_id'  => 'int',
            'plants_id'    => 'int',
            'drivers_id'   => 'int',
            'state_latest' => 'int',
        ];

        protected $fillable = [
            'tickets_id',
            'vehicles_id',
            'plants_id',
            'drivers_id',
            'state_latest',
        ];

        public function vehicle_workshop_ticket()
        {
            return $this->belongsTo(VehicleWorkshopTicketModel::class, 'drivers_id');
        }
    }
