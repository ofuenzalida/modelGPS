<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class MobileFuelPumpModel
     *
     * @property int             $id
     * @property string          $pump_number
     * @property float           $pump_lts
     * @property string          $vehicle_odo
     * @property string          $vehicle_hor
     * @property string          $guide_number
     * @property string          $other_vehicles
     * @property int             $vehicles_id
     * @property int             $guards_id
     * @property Carbon|null     $created_at
     * @property Carbon|null     $updated_at
     * @property string|null     $deleted_at
     *
     * @property MobileFuelGuard $mobile_fuel_guard
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class MobileFuelPumpModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'mobile_fuel_pump';

        protected $casts = [
            'pump_lts'    => 'float',
            'vehicles_id' => 'int',
            'guards_id'   => 'int',
        ];

        protected $fillable = [
            'pump_number',
            'pump_lts',
            'vehicle_odo',
            'vehicle_hor',
            'guide_number',
            'other_vehicles',
            'vehicles_id',
            'guards_id',
        ];

        public function mobile_fuel_guard()
        {
            return $this->belongsTo(MobileFuelGuard::class, 'guards_id');
        }
    }
