<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa\Report;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class HistoryVehicleEventWorkshopModel
     *
     * @property int                         $id
     * @property int|null                    $history_vehicle_workshop_id
     * @property bool                        $lost_transmit_5min
     * @property float|null                  $power_gps
     * @property Carbon|null                 $device_time_local
     * @property Carbon|null                 $created_at
     * @property Carbon|null                 $updated_at
     * @property string|null                 $deleted_at
     *
     * @property HistoryVehicleWorkshop|null $history_vehicle_workshop
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa\Report
     */
    class HistoryVehicleEventWorkshopModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'report.history_vehicle_event_workshop';

        protected $casts = [
            'history_vehicle_workshop_id' => 'int',
            'lost_transmit_5min'          => 'bool',
            'power_gps'                   => 'float',
        ];

        protected $dates = [
            'device_time_local',
        ];

        protected $fillable = [
            'history_vehicle_workshop_id',
            'lost_transmit_5min',
            'power_gps',
            'device_time_local',
        ];

        public function history_vehicle_workshop()
        {
            return $this->belongsTo(HistoryVehicleWorkshopModel::class);
        }
    }
