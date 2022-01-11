<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class MobileAppSoModel
     *
     * @property int         $id
     * @property int         $vehicles_id
     * @property int|null    $plants_id
     * @property int|null    $drivers_id
     * @property string|null $latitude
     * @property string|null $longitude
     * @property string|null $description
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     *
     * @property Vehicle     $vehicle
     * @property Plant|null  $plant
     * @property Driver|null $driver
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class MobileAppSoModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'mobile_app_sos';

        protected $casts = [
            'vehicles_id' => 'int',
            'plants_id'   => 'int',
            'drivers_id'  => 'int',
        ];

        protected $fillable = [
            'vehicles_id',
            'plants_id',
            'drivers_id',
            'latitude',
            'longitude',
            'description',
        ];

        public function vehicle()
        {
            return $this->belongsTo(VehicleModel::class, 'vehicles_id');
        }

        public function plant()
        {
            return $this->belongsTo(PlantModel::class, 'plants_id');
        }

        public function driver()
        {
            return $this->belongsTo(DriverModel::class, 'drivers_id');
        }
    }
