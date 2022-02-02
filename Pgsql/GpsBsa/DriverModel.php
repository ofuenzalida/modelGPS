<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class DriverModel
     *
     * @property int                         $id
     * @property string|null                 $rut
     * @property string                      $name
     * @property string                      $last_name
     * @property string|null                 $department
     * @property int|null                    $blocked
     * @property string|null                 $position
     * @property string|null                 $email
     * @property string|null                 $id_company
     * @property Carbon|null                 $created_at
     * @property Carbon|null                 $updated_at
     * @property string|null                 $deleted_at
     * @property int|null                    $mobil_number
     * @property string|null                 $mobil_model
     * @property string|null                 $mobil_company
     * @property string|null                 $ptt_username
     * @property string|null                 $mobil_imei
     * @property string|null                 $mobil_android_id
     *
     * @property Collection|Login[]          $logins
     * @property Collection|MobileAppSo[]    $mobile_app_sos
     * @property Collection|So[]             $sos
     * @property Collection|VehiclesRent[]   $vehicles_rents
     * @property Collection|VehiclesBulk[]   $vehicles_bulks
     * @property Collection|MobileAppLogin[] $mobile_app_logins
     * @property Collection|Vehicle[]        $vehicles
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa
     */
    class DriverModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'drivers';

        protected $casts = [
            'blocked'          => 'int',
            'mobil_number'     => 'int',
            'mobil_android_id' => 'string',
        ];

        protected $fillable = [
            'rut',
            'name',
            'last_name',
            'department',
            'blocked',
            'position',
            'email',
            'id_company',
            'mobil_number',
            'mobil_model',
            'mobil_company',
            'ptt_username',
            'mobil_imei',
            'mobil_android_id',
        ];

        public function logins()
        {
            return $this->hasMany(LoginModel::class, 'drivers_id');
        }

        public function mobile_app_sos()
        {
            return $this->hasMany(MobileAppSoModel::class, 'drivers_id');
        }

        public function sos()
        {
            return $this->hasMany(SoModel::class, 'drivers_id');
        }

        public function vehicles_rents()
        {
            return $this->hasMany(VehiclesRentModel::class, 'drivers_id');
        }

        public function vehicles_bulks()
        {
            return $this->hasMany(VehiclesBulkModel::class, 'drivers_id');
        }

        public function mobile_app_logins()
        {
            return $this->hasMany(MobileAppLoginModel::class, 'drivers_id');
        }

        public function vehicles()
        {
            return $this->hasMany(VehicleModel::class, 'drivers_id');
        }
    }
