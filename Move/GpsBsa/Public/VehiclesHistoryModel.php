<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class VehiclesHistoryModel
     *
     * @property int          $id
     * @property string|null  $truck_code
     * @property string|null  $lic_num
     * @property string|null  $descr
     * @property string|null  $owner_name
     * @property string|null  $truck_date
     * @property string|null  $assgn_driv_empl_code
     * @property string|null  $truck_type
     * @property string|null  $min_load_size
     * @property string|null  $max_load_size
     * @property int|null     $assgn_plant_code
     * @property string|null  $prim_trlr_code
     * @property int|null     $signl_unit_code
     * @property int|null     $inactive_code
     * @property int|null     $gps_imei
     * @property int|null     $device_id
     * @property int|null     $movil_imei
     * @property string|null  $description
     * @property int|null     $vehicles_id
     * @property int|null     $drivers_id
     * @property int|null     $plants_id
     * @property int|null     $state
     * @property int|null     $truck_type_id
     * @property Carbon|null  $created_at
     * @property Carbon|null  $updated_at
     * @property string|null  $deleted_at
     * @property int|null     $workshops_id
     * @property string|null  $name
     * @property int|null     $systems_id
     *
     * @property Vehicle|null $vehicle
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class VehiclesHistoryModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'vehicles_history';

        protected $casts = [
            'assgn_plant_code' => 'int',
            'signl_unit_code'  => 'int',
            'inactive_code'    => 'int',
            'gps_imei'         => 'int',
            'device_id'        => 'int',
            'movil_imei'       => 'int',
            'vehicles_id'      => 'int',
            'drivers_id'       => 'int',
            'plants_id'        => 'int',
            'state'            => 'int',
            'truck_type_id'    => 'int',
            'workshops_id'     => 'int',
            'systems_id'       => 'int',
        ];

        protected $fillable = [
            'truck_code',
            'lic_num',
            'descr',
            'owner_name',
            'truck_date',
            'assgn_driv_empl_code',
            'truck_type',
            'min_load_size',
            'max_load_size',
            'assgn_plant_code',
            'prim_trlr_code',
            'signl_unit_code',
            'inactive_code',
            'gps_imei',
            'device_id',
            'movil_imei',
            'description',
            'vehicles_id',
            'drivers_id',
            'plants_id',
            'state',
            'truck_type_id',
            'workshops_id',
            'name',
            'systems_id',
        ];

        public function vehicle()
        {
            return $this->belongsTo(Vehicle::class, 'vehicles_id');
        }
    }
