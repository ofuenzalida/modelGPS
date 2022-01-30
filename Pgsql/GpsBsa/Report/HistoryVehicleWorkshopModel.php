<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa\Report;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class HistoryVehicleWorkshopModel
     *
     * @property int                                      $id
     * @property int|null                                 $vehicles_id
     * @property int|null                                 $workshops_id
     * @property int|null                                 $plants_id
     * @property int|null                                 $drivers_id
     * @property int|null                                 $tickets_id
     * @property string|null                              $latitude
     * @property string|null                              $longitude
     * @property Carbon|null                              $created_at
     * @property Carbon|null                              $updated_at
     * @property string|null                              $deleted_at
     *
     * @property VehicleWorkshop|null                     $vehicle_workshop
     * @property Collection|HistoryVehicleEventWorkshop[] $history_vehicle_event_workshops
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa\Report
     */
    class HistoryVehicleWorkshopModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'report.history_vehicle_workshop';

        protected $casts = [
            'vehicles_id'  => 'int',
            'workshops_id' => 'int',
            'plants_id'    => 'int',
            'drivers_id'   => 'int',
            'tickets_id'   => 'int',
        ];

        protected $fillable = [
            'vehicles_id',
            'workshops_id',
            'plants_id',
            'drivers_id',
            'tickets_id',
            'latitude',
            'longitude',
        ];

        public function vehicle_workshop()
        {
            return $this->belongsTo(VehicleWorkshopModel::class, 'tickets_id');
        }

        public function history_vehicle_event_workshops()
        {
            return $this->hasMany(HistoryVehicleEventWorkshopModel::class);
        }
    }
