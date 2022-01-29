<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class PlantModel
     *
     * @property int                                    $id
     * @property string|null                            $plant_code
     * @property string|null                            $addr_line_1
     * @property string|null                            $name
     * @property string|null                            $short_name
     * @property string|null                            $addr_postcd
     * @property int|null                               $plants_zones_id
     * @property int|null                               $plants_geofences_id
     * @property Carbon|null                            $created_at
     * @property Carbon|null                            $updated_at
     * @property string|null                            $deleted_at
     * @property int|null                               $tkting_dev_type
     * @property string|null                            $latitude
     * @property string|null                            $longitude
     * @property string|null                            $address
     *
     * @property PlantsZone|null                        $plants_zone
     * @property PlantsGeofence|null                    $plants_geofence
     * @property Collection|ConfigurationDeliveryMail[] $configuration_delivery_mails
     * @property Collection|Job[]                       $jobs
     * @property Collection|Login[]                     $logins
     * @property Collection|MobileAppSo[]               $mobile_app_sos
     * @property Collection|PlantsFeature[]             $plants_features
     * @property Collection|User[]                      $users
     * @property Collection|PlantsHistory[]             $plants_histories
     * @property Collection|So[]                        $sos
     * @property Collection|ToolsBatteryOffHistory[]    $tools_battery_off_histories
     * @property Collection|VehiclesRent[]              $vehicles_rents
     * @property Collection|VehiclesBulk[]              $vehicles_bulks
     * @property Collection|TicketsMovement[]           $tickets_movements
     * @property Collection|Coverage[]                  $coverages
     * @property Collection|MobileAppLogin[]            $mobile_app_logins
     * @property Collection|Ticket[]                    $tickets
     * @property Collection|Vehicle[]                   $vehicles
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class PlantModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'plants';

        protected $casts = [
            'plants_zones_id'     => 'int',
            'plants_geofences_id' => 'int',
            'tkting_dev_type'     => 'int',
        ];

        protected $fillable = [
            'plant_code',
            'addr_line_1',
            'name',
            'short_name',
            'addr_postcd',
            'plants_zones_id',
            'plants_geofences_id',
            'tkting_dev_type',
            'latitude',
            'longitude',
            'address',
        ];

        public function plants_zone()
        {
            return $this->belongsTo(PlantsZoneModel::class, 'plants_zones_id');
        }

        public function plants_geofence()
        {
            return $this->belongsTo(PlantsGeofenceModel::class, 'plants_geofences_id');
        }

        public function configuration_delivery_mails()
        {
            return $this->hasMany(ConfigurationDeliveryMailModel::class, 'plants_id');
        }

        public function jobs()
        {
            return $this->belongsToMany(JobModel::class, 'jobs_x_plants', 'plants_id', 'jobs_id')
                        ->withPivot('id', 'deleted_at')
                        ->withTimestamps();
        }

        public function logins()
        {
            return $this->hasMany(LoginModel::class, 'plants_id');
        }

        public function mobile_app_sos()
        {
            return $this->hasMany(MobileAppSoModel::class, 'plants_id');
        }

        public function plants_features()
        {
            return $this->hasMany(PlantsFeatureModel::class, 'plants_id');
        }

        public function users()
        {
            return $this->belongsToMany(UserModel::class, 'plants_has_users', 'plants_id', 'users_id')
                        ->withPivot('id', 'view_vehicle', 'view_geofence');
        }

        public function plants_histories()
        {
            return $this->hasMany(PlantsHistoryModel::class, 'plants_id');
        }

        public function sos()
        {
            return $this->hasMany(SoModel::class, 'plants_id');
        }

        public function tools_battery_off_histories()
        {
            return $this->hasMany(ToolsBatteryOffHistoryModel::class, 'plants_id');
        }

        public function vehicles_rents()
        {
            return $this->hasMany(VehiclesRentModel::class, 'plants_id');
        }

        public function vehicles_bulks()
        {
            return $this->hasMany(VehiclesBulkModel::class, 'plants_id');
        }

        public function tickets_movements()
        {
            return $this->hasMany(TicketsMovementModel::class, 'plants_id');
        }

        public function coverages()
        {
            return $this->belongsToMany(CoverageModel::class, 'coverages_has_plants', 'plants_id', 'coverages_id')
                        ->withPivot('id');
        }

        public function mobile_app_logins()
        {
            return $this->hasMany(MobileAppLoginModel::class, 'plants_id');
        }

        public function tickets()
        {
            return $this->hasMany(TicketModel::class, 'plants_id');
        }

        public function vehicles()
        {
            return $this->hasMany(VehicleModel::class, 'plants_id');
        }
    }
