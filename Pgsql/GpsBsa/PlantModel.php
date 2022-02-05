<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;
    use DB;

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
     * @property Collection|Vehicle[]                   $vehicles
     * @property Collection|Ticket[]                    $tickets
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa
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

        public function plantsZone()
        {
            return $this->belongsTo(PlantsZoneModel::class, 'plants_zones_id');
        }

        public function plantsGeofence()
        {
            return $this->belongsTo(PlantsGeofenceModel::class, 'plants_geofences_id');
        }

        public function configurationDeliveryMails()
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

        public function mobileAppSos()
        {
            return $this->hasMany(MobileAppSoModel::class, 'plants_id');
        }

        public function plantsFeatures()
        {
            return $this->hasMany(PlantsFeatureModel::class, 'plants_id');
        }

        public function users()
        {
            return $this->belongsToMany(UserModel::class, 'plants_has_users', 'plants_id', 'users_id')
                        ->withPivot('id', 'view_vehicle', 'view_geofence');
        }

        public function plantsHistories()
        {
            return $this->hasMany(PlantsHistoryModel::class, 'plants_id');
        }

        public function sos()
        {
            return $this->hasMany(SoModel::class, 'plants_id');
        }

        public function toolsBatteryOffHistories()
        {
            return $this->hasMany(ToolsBatteryOffHistoryModel::class, 'plants_id');
        }

        public function vehiclesRents()
        {
            return $this->hasMany(VehiclesRentModel::class, 'plants_id');
        }

        public function vehiclesBulks()
        {
            return $this->hasMany(VehiclesBulkModel::class, 'plants_id');
        }

        public function ticketsMovements()
        {
            return $this->hasMany(TicketsMovementModel::class, 'plants_id');
        }

        public function coverages()
        {
            return $this->belongsToMany(CoverageModel::class, 'coverages_has_plants', 'plants_id', 'coverages_id')
                        ->withPivot('id');
        }

        public function mobileAppLogins()
        {
            return $this->hasMany(MobileAppLoginModel::class, 'plants_id');
        }

        public function vehicles()
        {
            return $this->hasMany(VehicleModel::class, 'plants_id');
        }

        public function tickets()
        {
            return $this->hasMany(TicketModel::class, 'plants_id');
        }

        /**
         * zone
         *
         * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
         */
        public function jobPlant($date = NULL, $plants_id = NULL)
        {

            if(is_null($date))
            {
                $date = date('d/m/Y');
            }

            return DB::table('plants')
                     ->join('jobs_x_plants', 'jobs_x_plants.plants_id', '=', 'plants.id')
                     ->leftJoin('jobs', 'jobs.id', '=', 'jobs_x_plants.jobs_id')
                     ->select('jobs_x_plants.plants_id', 'plants.*', 'jobs.*')
                ///->where('jobs.date', $date)
                     ->where('plants.id', $plants_id)
                     ->where('jobs.updated_at', '>=', date('Y-m-d').' 00:00:00')
                     ->get();
        }

        /**
         * @param $user_id
         * @param $ajax
         *
         * @return mixed
         */
        public static function plantsByUser($user_id = NULL, $ajax = FALSE)
        {

            if($ajax === TRUE)
            {
                return DB::table('plants')
                         ->join('plants_has_users', 'plants_has_users.plants_id', '=', 'plants.id')
                         ->select('plants_has_users.plants_id', 'plants.*')
                         ->where('plants_has_users.view_vehicle', TRUE)
                         ->where('plants_has_users.users_id', $user_id)
                         ->get();
            }
            else
            {
                return DB::table('plants')
                         ->join('plants_has_users', 'plants_has_users.plants_id', '=', 'plants.id')
                         ->join('plants_zones', 'plants_zones.id', '=', 'plants.plants_zones_id')
                         ->select('plants_has_users.plants_id', 'plants.*', 'plants.name AS name_plant', 'plants_zones.*')
                         ->where('plants_has_users.view_vehicle', TRUE)
                         ->where('plants_has_users.users_id', $user_id)
                         ->get();
            }

        }

        /**
         * @param $user_id
         *
         * @return mixed
         */
        public static function geofencesByUser($user_id = NULL)
        {
            return DB::table('plants')
                     ->select('plants_has_users.plants_id', 'plants.*')
                     ->join('plants_has_users', 'plants_has_users.plants_id', '=', 'plants.id')
                     ->where('plants_has_users.view_geofence', TRUE)
                     ->where('plants_has_users.users_id', $user_id)
                     ->get();
        }

        public static function getPlantsByUser($user_id = NULL)
        {
            $plants = [];
            if(!is_null($user_id))
            {
                $plants = DB::select(DB::raw("SELECT
                                                    p.*
                                                 FROM
                                                    plants_has_users AS phu
                                                 INNER JOIN
                                                    plants AS p
                                                 ON
                                                    (p.id = phu.plants_id)
                                                 WHERE
                                                    phu.users_id = ".$user_id."
                                                 ORDER BY p.name ASC"));
            }

            return $plants;

        }

        /**
         *
         * Funcion encargada de retornar todas las plantas asociadas con los vehiculos
         *
         * @param null $user_id
         *
         * @return array
         */
        public static function getPlantsAndVehiclesByUser($user_id = NULL)
        {
            $plantsVehicles = [];

            if(!is_null($user_id))
            {
                $plantsVehicles = DB::select(DB::raw("SELECT
                                                    p.*
                                                 FROM
                                                    plants_has_users AS phu
                                                 INNER JOIN
                                                    plants AS p
                                                 ON
                                                    (p.id = phu.plants_id)
                                                 WHERE
                                                    phu.users_id =".$user_id."
                                                 ORDER BY p.name ASC"));
                if(!empty($plantsVehicles))
                {

                    foreach($plantsVehicles as $plant)
                    {

                        $vehicles = DB::select(DB::raw("SELECT
                        v.id, v.latitude, v.longitude, v.latest_positions_new, v.inactive_code, v.truck_code,
                        v.lic_num, v.owner_name, v.assgn_plant_code, v.gps_imei, v.drivers_id, v.course,
                        v.name, v.drivers_id, v.truck_code, v.device_time, v.power_gps, v.workshops_id,
                        v.ignition, v.speed, v.state, v.tickets_id, v.device_time_local, v.lic_num, v.rssi,
                        v.operator, v.power_truck, v.rpm, v.odometer, v.horometer, d.name AS drive_name,
                        d.last_name AS drive_last_name, t.id as ticket_id, t.id_ticket, t.vehicle_unit_code,
                        t.t_date_time, t.t_utc_date_time, t.t_category, t.t_subtype, t.t_order_date,
                        t.t_order_code, t.t_m_tp_sj_id, t.t_m_tp_sj_a_postal_code, t.t_m_tp_sj_a_full_address,
                        t.t_m_tp_ji_ticket_code, t.t_m_tp_sd_a_full_address, t.t_m_tp_ji_order_code,
                        t.t_m_tp_ji_t_m_tp_ji_ticket_qty, t.state, t.t_m_tp_ss_id, t.t_m_tp_sd_id,
                        t.loading_manual_movement, t.loading_manual_movement_user, ts.start_or_end, ts.load,
                        ts.load_start, ts.to_job, ts.to_job_start, ts.job, ts.job_start, ts.unload, ts.unload_start,
                        ts.to_plant, ts.to_plant_start, ts.plant, ts.plant_start
                        FROM
                            vehicles AS v
                        LEFT JOIN
                            drivers AS d
                        ON
                            (d.id = v.drivers_id)
                        LEFT JOIN
                            tickets AS t
                        ON
                            (v.tickets_id = t.id)
                        LEFT JOIN
                            tickets_status AS ts
                        ON
                            (ts.tickets_id = t.id)
                        WHERE
                            v.plants_id =  ".$plant->id."
                        AND
                            v.gps_imei IS NOT NULL
                        ORDER BY v.truck_code ASC"));

                        if(!empty($vehicles))
                        {
                            $plant->vehicles = $vehicles;
                        }
                        else
                        {
                            $plant->vehicles = [];
                        }

                    }

                }
            }

            return $plantsVehicles;

        }

        /**
         * @param $user_id
         *
         * @return array
         */
        public static function getPlantsGeofencesByUser($user_id = NULL)
        {
            $plantsGeofences = [];

            if(!is_null($user_id))
            {
                $plantsGeofences = DB::select(DB::raw("SELECT
                                                 DISTINCT pg.name,
                                                    pg.*
                                                 FROM
                                                    plants_has_users AS phu
                                                 INNER JOIN
                                                    plants AS p
                                                 ON
                                                    (p.id = phu.plants_id)
                                                 INNER JOIN
                                                    plants_geofences AS pg
                                                 ON
                                                    (pg.id = p.plants_geofences_id)
                                                 WHERE
                                                    phu.users_id =".$user_id."
                                                 ORDER BY pg.name ASC"));
                if(!empty($plantsGeofences))
                {
                    foreach($plantsGeofences as $pg)
                    {

                        $plant_codes      = DB::select(DB::raw("SELECT
                                                                    plant_code
                                                                FROM
                                                                    plants
                                                                WHERE
                                                                    plants_geofences_id =".$pg->id."
                                                                ORDER BY plant_code ASC"));
                        $pg->plants_codes = $plant_codes;
                    }
                }
            }

            return $plantsGeofences;
        }
    }
