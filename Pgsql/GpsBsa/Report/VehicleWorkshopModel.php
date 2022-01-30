<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa\Report;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class VehicleWorkshopModel
     *
     * @property int                  $id
     * @property int|null             $vehicles_id
     * @property int|null             $workshops_id
     * @property int|null             $plants_id
     * @property int|null             $drivers_id
     * @property int|null             $tickets_id
     * @property Carbon|null          $in
     * @property string|null          $latitude_in
     * @property string|null          $longitude_in
     * @property Carbon|null          $out
     * @property string|null          $latitude_out
     * @property string|null          $longitude_out
     * @property Carbon|null          $device_time_local
     * @property Carbon|null          $created_at
     * @property Carbon|null          $updated_at
     * @property string|null          $deleted_at
     *
     * @property VehicleWorkshop|null $vehicle_workshop
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa\Report
     */
    class VehicleWorkshopModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'report.vehicle_workshop';

        protected $casts = [
            'vehicles_id'  => 'int',
            'workshops_id' => 'int',
            'plants_id'    => 'int',
            'drivers_id'   => 'int',
            'tickets_id'   => 'int',
        ];

        protected $dates = [
            'in',
            'out',
            'device_time_local',
        ];

        protected $fillable = [
            'vehicles_id',
            'workshops_id',
            'plants_id',
            'drivers_id',
            'tickets_id',
            'in',
            'latitude_in',
            'longitude_in',
            'out',
            'latitude_out',
            'longitude_out',
            'device_time_local',
        ];

        public function vehicle_workshop()
        {
            return $this->belongsTo(VehicleWorkshopModel::class, 'tickets_id');
        }
    }
