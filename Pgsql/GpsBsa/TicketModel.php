<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa;

    use App\Models\GpsJob\Ticket\TicketHasCoverageHasPlantModel;
    use App\Models\GpsJob\Ticket\TicketStateModel;
    use App\Models\GpsJob\Ticket\TicketXGeofenceModel;
    use Carbon\Carbon;
    use DB;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class TicketModel
     *
     * @property int                           $id
     * @property string|null                   $id_ticket
     * @property int|null                      $signal_unit_code
     * @property int|null                      $vehicle_unit_code
     * @property Carbon|null                   $t_date_time
     * @property Carbon|null                   $t_utc_date_time
     * @property string|null                   $t_category
     * @property string|null                   $t_type
     * @property string|null                   $t_subtype
     * @property string|null                   $t_origin
     * @property Carbon|null                   $t_order_date
     * @property int|null                      $t_order_code
     * @property int|null                      $t_m_tp_ss_id
     * @property string|null                   $t_m_tp_ss_type
     * @property int|null                      $t_m_tp_ss_radius
     * @property string|null                   $t_m_tp_ss_radius_unit_of_measure
     * @property string|null                   $t_m_tp_ss_g_latitude
     * @property string|null                   $t_m_tp_ss_g_latitude_hemisphere
     * @property string|null                   $t_m_tp_ss_g_longitude
     * @property string|null                   $t_m_tp_ss_g_longitude_hemisphere
     * @property int|null                      $t_m_tp_ss_g_satellites
     * @property int|null                      $t_m_tp_ss_g_heading
     * @property int|null                      $t_m_tp_ss_g_antenna
     * @property int|null                      $t_m_tp_ss_g_speed
     * @property string|null                   $t_m_tp_ss_g_speed_unit_of_measure
     * @property string|null                   $t_m_tp_ss_a_street
     * @property string|null                   $t_m_tp_ss_a_city
     * @property string|null                   $t_m_tp_ss_a_state_province
     * @property string|null                   $t_m_tp_ss_a_postal_code
     * @property int|null                      $t_m_tp_ss_a_country
     * @property string|null                   $t_m_tp_ss_a_full_address
     * @property string|null                   $t_m_tp_sj_id
     * @property string|null                   $t_m_tp_sj_type
     * @property int|null                      $t_m_tp_sj_radius
     * @property string|null                   $t_m_tp_sj_radius_unit_of_measure
     * @property string|null                   $t_m_tp_sj_g_latitude
     * @property string|null                   $t_m_tp_sj_g_latitude_hemisphere
     * @property string|null                   $t_m_tp_sj_g_longitude
     * @property string|null                   $t_m_tp_sj_g_longitude_hemisphere
     * @property int|null                      $t_m_tp_sj_g_satellites
     * @property int|null                      $t_m_tp_sj_g_heading
     * @property int|null                      $t_m_tp_sj_g_antenna
     * @property int|null                      $t_m_tp_sj_g_speed
     * @property string|null                   $t_m_tp_sj_g_speed_unit_of_measure
     * @property string|null                   $t_m_tp_sj_a_street
     * @property string|null                   $t_m_tp_sj_a_city
     * @property string|null                   $t_m_tp_sj_a_state_province
     * @property int|null                      $t_m_tp_sj_a_postal_code
     * @property string|null                   $t_m_tp_sj_a_country
     * @property string|null                   $t_m_tp_sj_a_full_address
     * @property int|null                      $t_m_tp_sd_id
     * @property string|null                   $t_m_tp_sd_type
     * @property int|null                      $t_m_tp_sd_radius
     * @property string|null                   $t_m_tp_sd_radius_unit_of_measure
     * @property string|null                   $t_m_tp_sd_g_latitude
     * @property string|null                   $t_m_tp_sd_g_latitude_hemisphere
     * @property string|null                   $t_m_tp_sd_g_longitude
     * @property string|null                   $t_m_tp_sd_g_longitude_hemisphere
     * @property int|null                      $t_m_tp_sd_g_satellites
     * @property int|null                      $t_m_tp_sd_g_heading
     * @property int|null                      $t_m_tp_sd_g_antenna
     * @property int|null                      $t_m_tp_sd_g_speed
     * @property string|null                   $t_m_tp_sd_g_speed_unit_of_measure
     * @property string|null                   $t_m_tp_sd_a_street
     * @property string|null                   $t_m_tp_sd_a_city
     * @property string|null                   $t_m_tp_sd_a_state_province
     * @property int|null                      $t_m_tp_sd_a_postal_code
     * @property string|null                   $t_m_tp_sd_a_country
     * @property string|null                   $t_m_tp_sd_a_full_address
     * @property int|null                      $t_m_tp_ji_order_date
     * @property int|null                      $t_m_tp_ji_order_code
     * @property int|null                      $t_m_tp_ji_ticket_code
     * @property float|null                    $t_m_tp_ji_t_m_tp_ji_ticket_qty
     * @property string|null                   $t_m_tp_ji_ticket_quantity_uom_ISO_CODE
     * @property string|null                   $description
     * @property int|null                      $plants_id
     * @property int|null                      $vehicles_id
     * @property int|null                      $state
     * @property int|null                      $coverage_within
     * @property Carbon|null                   $created_at
     * @property Carbon|null                   $updated_at
     * @property string|null                   $deleted_at
     * @property int|null                      $count
     * @property string|null                   $latitude
     * @property string|null                   $longitude
     * @property string|null                   $name
     * @property int|null                      $geofences_id
     * @property int|null                      $alert_geofence_id_in
     * @property int|null                      $alert_geofence_id_out
     * @property bool|null                     $alert_geofence
     * @property int|null                      $alert_device_id
     * @property bool|null                     $alert_device
     * @property string|null                   $polygon
     * @property string|null                   $polygon_color
     * @property string|null                   $polygon_color_border
     * @property string|null                   $polygon_color_tag
     * @property int|null                      $gps_track_msg_inbound_new_id
     * @property bool                          $fornax
     * @property int|null                      $delete_geofence
     * @property bool                          $fornax_time
     * @property int|null                      $gps_track_msg_inbound_can_id
     * @property string|null                   $msg_ticket_can
     * @property int|null                      $georeference_by
     * @property bool|null                     $loading_manual_movement
     * @property string|null                   $loading_manual_movement_user
     * @property int|null                      $radius
     * @property bool|null                     $unload_button
     * @property int|null                      $count_repeat
     * @property int|null                      $count_id_ticket
     * @property int|null                      $count_plant_vehicle
     * @property int|null                      $count_plant
     * @property int|null                      $count_vehicle
     *
     * @property Plant|null                    $plant
     * @property Vehicle|null                  $vehicle
     * @property Collection|Coverage[]         $coverages
     * @property Collection|TicketsStatus[]    $tickets_statuses
     * @property Collection|TicketsXGeofence[] $tickets_x_geofences
     * @property Collection|TicketsMovement[]  $tickets_movements
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa
     */
    class TicketModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'tickets';

        protected $casts = [
            'signal_unit_code'               => 'int',
            'vehicle_unit_code'              => 'int',
            't_order_code'                   => 'int',
            't_m_tp_ss_id'                   => 'int',
            't_m_tp_ss_radius'               => 'int',
            't_m_tp_ss_g_satellites'         => 'int',
            't_m_tp_ss_g_heading'            => 'int',
            't_m_tp_ss_g_antenna'            => 'int',
            't_m_tp_ss_g_speed'              => 'int',
            't_m_tp_ss_a_country'            => 'int',
            't_m_tp_sj_radius'               => 'int',
            't_m_tp_sj_g_satellites'         => 'int',
            't_m_tp_sj_g_heading'            => 'int',
            't_m_tp_sj_g_antenna'            => 'int',
            't_m_tp_sj_g_speed'              => 'int',
            't_m_tp_sj_a_postal_code'        => 'int',
            't_m_tp_sd_id'                   => 'int',
            't_m_tp_sd_radius'               => 'int',
            't_m_tp_sd_g_satellites'         => 'int',
            't_m_tp_sd_g_heading'            => 'int',
            't_m_tp_sd_g_antenna'            => 'int',
            't_m_tp_sd_g_speed'              => 'int',
            't_m_tp_sd_a_postal_code'        => 'int',
            't_m_tp_ji_order_date'           => 'int',
            't_m_tp_ji_order_code'           => 'int',
            't_m_tp_ji_ticket_code'          => 'int',
            't_m_tp_ji_t_m_tp_ji_ticket_qty' => 'float',
            'plants_id'                      => 'int',
            'vehicles_id'                    => 'int',
            'state'                          => 'int',
            'coverage_within'                => 'int',
            'count'                          => 'int',
            'geofences_id'                   => 'int',
            'alert_geofence_id_in'           => 'int',
            'alert_geofence_id_out'          => 'int',
            'alert_geofence'                 => 'bool',
            'alert_device_id'                => 'int',
            'alert_device'                   => 'bool',
            'gps_track_msg_inbound_new_id'   => 'int',
            'fornax'                         => 'bool',
            'delete_geofence'                => 'int',
            'fornax_time'                    => 'bool',
            'gps_track_msg_inbound_can_id'   => 'int',
            'georeference_by'                => 'int',
            'loading_manual_movement'        => 'bool',
            'radius'                         => 'int',
            'unload_button'                  => 'bool',
            'count_repeat'                   => 'int',
            'count_id_ticket'                => 'int',
            'count_plant_vehicle'            => 'int',
            'count_plant'                    => 'int',
            'count_vehicle'                  => 'int',
        ];

        protected $dates = [
            't_date_time',
            't_utc_date_time',
            't_order_date',
        ];

        protected $fillable = [
            'id_ticket',
            'signal_unit_code',
            'vehicle_unit_code',
            't_date_time',
            't_utc_date_time',
            't_category',
            't_type',
            't_subtype',
            't_origin',
            't_order_date',
            't_order_code',
            't_m_tp_ss_id',
            't_m_tp_ss_type',
            't_m_tp_ss_radius',
            't_m_tp_ss_radius_unit_of_measure',
            't_m_tp_ss_g_latitude',
            't_m_tp_ss_g_latitude_hemisphere',
            't_m_tp_ss_g_longitude',
            't_m_tp_ss_g_longitude_hemisphere',
            't_m_tp_ss_g_satellites',
            't_m_tp_ss_g_heading',
            't_m_tp_ss_g_antenna',
            't_m_tp_ss_g_speed',
            't_m_tp_ss_g_speed_unit_of_measure',
            't_m_tp_ss_a_street',
            't_m_tp_ss_a_city',
            't_m_tp_ss_a_state_province',
            't_m_tp_ss_a_postal_code',
            't_m_tp_ss_a_country',
            't_m_tp_ss_a_full_address',
            't_m_tp_sj_id',
            't_m_tp_sj_type',
            't_m_tp_sj_radius',
            't_m_tp_sj_radius_unit_of_measure',
            't_m_tp_sj_g_latitude',
            't_m_tp_sj_g_latitude_hemisphere',
            't_m_tp_sj_g_longitude',
            't_m_tp_sj_g_longitude_hemisphere',
            't_m_tp_sj_g_satellites',
            't_m_tp_sj_g_heading',
            't_m_tp_sj_g_antenna',
            't_m_tp_sj_g_speed',
            't_m_tp_sj_g_speed_unit_of_measure',
            't_m_tp_sj_a_street',
            't_m_tp_sj_a_city',
            't_m_tp_sj_a_state_province',
            't_m_tp_sj_a_postal_code',
            't_m_tp_sj_a_country',
            't_m_tp_sj_a_full_address',
            't_m_tp_sd_id',
            't_m_tp_sd_type',
            't_m_tp_sd_radius',
            't_m_tp_sd_radius_unit_of_measure',
            't_m_tp_sd_g_latitude',
            't_m_tp_sd_g_latitude_hemisphere',
            't_m_tp_sd_g_longitude',
            't_m_tp_sd_g_longitude_hemisphere',
            't_m_tp_sd_g_satellites',
            't_m_tp_sd_g_heading',
            't_m_tp_sd_g_antenna',
            't_m_tp_sd_g_speed',
            't_m_tp_sd_g_speed_unit_of_measure',
            't_m_tp_sd_a_street',
            't_m_tp_sd_a_city',
            't_m_tp_sd_a_state_province',
            't_m_tp_sd_a_postal_code',
            't_m_tp_sd_a_country',
            't_m_tp_sd_a_full_address',
            't_m_tp_ji_order_date',
            't_m_tp_ji_order_code',
            't_m_tp_ji_ticket_code',
            't_m_tp_ji_t_m_tp_ji_ticket_qty',
            't_m_tp_ji_ticket_quantity_uom_ISO_CODE',
            'description',
            'plants_id',
            'vehicles_id',
            'state',
            'coverage_within',
            'count',
            'latitude',
            'longitude',
            'name',
            'geofences_id',
            'alert_geofence_id_in',
            'alert_geofence_id_out',
            'alert_geofence',
            'alert_device_id',
            'alert_device',
            'polygon',
            'polygon_color',
            'polygon_color_border',
            'polygon_color_tag',
            'gps_track_msg_inbound_new_id',
            'fornax',
            'delete_geofence',
            'fornax_time',
            'gps_track_msg_inbound_can_id',
            'msg_ticket_can',
            'georeference_by',
            'loading_manual_movement',
            'loading_manual_movement_user',
            'radius',
            'unload_button',
            'count_repeat',
            'count_id_ticket',
            'count_plant_vehicle',
            'count_plant',
            'count_vehicle',
        ];

        /**
         * Validation rules
         *
         * @var array
         */
        public static $rules = [];
        /**
         * Validation rules
         *
         * @var array
         */
        public static $messages = [];

        public function plant()
        {
            return $this->belongsTo(PlantModel::class, 'plants_id');
        }

        public function vehicle()
        {
            return $this->belongsTo(VehicleModel::class, 'vehicles_id');
        }

        public function coverages()
        {
            return $this->belongsToMany(CoverageModel::class, 'tickets_has_coverages_has_plants', 'tickets_id', 'coverages_id')
                        ->withPivot('id', 'is_coverage', 'deleted_at')
                        ->withTimestamps();
        }

        public function ticketsStatus()
        {
            return $this->hasOne(TicketsStatusModel::class, 'tickets_id');
        }

        public function tickets_x_geofences()
        {
            return $this->hasMany(TicketsXGeofenceModel::class);
        }

        public function tickets_movements()
        {
            return $this->hasMany(TicketsMovementModel::class, 'tickets_id');
        }


        public function status()
        {
            return $this->hasOne(TicketStateModel::class, 'tickets_id');
        }

        /**
         * ticketsStatuses
         *
         * @return \Illuminate\Database\Eloquent\Relations\HasMany
         */
        public function ticketsStatuses()
        {
            return $this->hasMany(TicketStateModel::class, 'tickets_id');
        }

        /**
         * ticketsHasCoveragesHasPlants
         *
         * @return \Illuminate\Database\Eloquent\Relations\HasMany
         */
        public function ticketsHasCoveragesHasPlants()
        {
            return $this->hasMany(TicketHasCoverageHasPlantModel::class, 'tickets_id');
        }

        /**
         * ticketsXGeofences
         *
         * @return \Illuminate\Database\Eloquent\Relations\HasMany
         */
        public function ticketsXGeofences()
        {
            return $this->hasMany(TicketXGeofenceModel::class, 'ticket_id');
        }

        /**
         * ticketsStatuses
         *
         * @return \Illuminate\Database\Eloquent\Relations\HasMany
         */
        public function ticketStatus()
        {
            return $this->hasOne(TicketStateModel::class, 'tickets_id');
        }

        /**
         * truck
         *
         * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
         */
        public function truck()
        {
            return $this->belongsTo(VehicleModel::class, 'vehicles_id');
        }


        public static function countAllTicketDay($date)
        {
            return DB::table('tickets')
                     ->where(function($q) use ($date)
                     {
                         $q->where('created_at', '>=', $date.' 00:00:00')
                           ->where('created_at', '<=', $date.' 23:59:59');
                     })
                     ->count();
        }

        public static function countTicketState($date, $plant = NULL, $coverage_within = 1, $state = 2)
        {
            if($state)
            {
                return DB::table('tickets')
                         ->where(function($q) use ($date)
                         {
                             $q->where('created_at', '>=', $date.' 00:00:00')
                               ->where('created_at', '<=', $date.' 23:59:59');
                         })
                         ->where('plants_id', trim($plant))
                    ///->where('coverage_within', $coverage_within)
                         ->where('state', $state)
                         ->count();
            }
            elseif(!is_null($plant))
            {
                return DB::table('tickets')
                         ->where(function($q) use ($date)
                         {
                             $q->where('created_at', '>=', $date.' 00:00:00')
                               ->where('created_at', '<=', $date.' 23:59:59');
                         })
                         ->where('plants_id', trim($plant))
                    ///->where('coverage_within', $coverage_within)
                         ->count();
            }
            else
            {
                return DB::table('tickets')
                         ->where(function($q) use ($date)
                         {
                             $q->where('created_at', '>=', $date.' 00:00:00')
                               ->where('created_at', '<=', $date.' 23:59:59');
                         })
                         ->where('coverage_within', $coverage_within)
                         ->count();
            }
        }


        /**
         * Retorna la suma de carga total programada en M3
         *
         * @param $date
         *
         * @return
         */
        public static function sumCycleProgrammed($date, $plant = NULL)
        {
            if(!is_null($plant))
            {
                return DB::table('tickets')
                         ->where(function($q) use ($date)
                         {
                             $q->where('created_at', '>=', $date.' 00:00:00')
                               ->where('created_at', '<=', $date.' 23:59:59');
                         })
                         ->where(function($q)
                         {
                             $q->where('state', 2)     /// ACK
                               ->orWhere('state', 4)   /// A OBRA
                               ->orWhere('state', 5)   /// EN OBRA
                               ->orWhere('state', 8)   /// DESCARGANDO
                               ->orWhere('state', 12)  /// A PLANTA
                               ->orWhere('state', 13); /// EN PLANTA
                         })
                         ->where('plants_id', trim($plant))
                    ///->where('coverage_within', 1)
                         ->sum('t_m_tp_ji_t_m_tp_ji_ticket_qty');
            }
            else
            {
                return DB::table('tickets')
                         ->where(function($q) use ($date)
                         {
                             $q->where('created_at', '>=', $date.' 00:00:00')
                               ->where('created_at', '<=', $date.' 23:59:59');
                         })
                         ->where(function($q)
                         {
                             $q->where('state', 2)     /// ACK
                               ->orWhere('state', 4)   /// A OBRA
                               ->orWhere('state', 5)   /// EN OBRA
                               ->orWhere('state', 8)   /// DESCARGANDO
                               ->orWhere('state', 12)  /// A PLANTA
                               ->orWhere('state', 13); /// EN PLANTA
                         })
                    ///->where('coverage_within', 1)
                         ->sum('t_m_tp_ji_t_m_tp_ji_ticket_qty');
            }

        }

        /**
         * Retorna la suma total de carga incompleta en M3
         *
         * @param $date
         *
         * @return mixed
         */
        public static function sumCycleIncompleted($date, $plant = NULL)
        {
            if(!is_null($plant))
            {
                return DB::table('tickets')
                         ->where(function($q) use ($date)
                         {
                             $q->where('created_at', '>=', $date.' 00:00:00')
                               ->where('created_at', '<=', $date.' 23:59:59');
                         })
                         ->where(function($q)
                         {
                             $q->where('state', 2)     /// ACK
                               ->orWhere('state', 4)   /// A OBRA
                               ->orWhere('state', 5)   /// EN OBRA
                               ->orWhere('state', 8)   /// DESCARGANDO
                               ->orWhere('state', 12);  /// A PLANTA
                             /// ->orWhere('state', 13); /// EN PLANTA
                         })
                         ->where('plants_id', trim($plant))
                    ///->where('coverage_within', 1)
                         ->sum('t_m_tp_ji_t_m_tp_ji_ticket_qty');
            }
            else
            {
                return DB::table('tickets')
                         ->where(function($q) use ($date)
                         {
                             $q->where('created_at', '>=', $date.' 00:00:00')
                               ->where('created_at', '<=', $date.' 23:59:59');
                         })
                         ->where(function($q)
                         {
                             $q->where('state', 2)     /// ACK
                               ->orWhere('state', 4)   /// A OBRA
                               ->orWhere('state', 5)   /// EN OBRA
                               ->orWhere('state', 8)   /// DESCARGANDO
                               ->orWhere('state', 12);  /// A PLANTA
                             /// ->orWhere('state', 13); /// EN PLANTA
                         })
                    ///->where('coverage_within', 1)
                         ->sum('t_m_tp_ji_t_m_tp_ji_ticket_qty');
            }

        }

        /**
         * Retorna la suma total de carga completada, Ciclo Cerrado
         *
         * @param $date
         *
         * @return mixed
         */
        public static function sumCycleCompleted($date, $plant = NULL)
        {
            if(!is_null($plant))
            {
                return DB::table('tickets')
                         ->where(function($q) use ($date)
                         {
                             $q->where('created_at', '>=', $date.' 00:00:00')
                               ->where('created_at', '<=', $date.' 23:59:59');
                         })
                         ->where(function($q)
                         {
                             $q->where('state', 13);  /// EN PLANTA
                         })
                         ->where('plants_id', trim($plant))
                    ///->where('coverage_within', 1)
                         ->sum('t_m_tp_ji_t_m_tp_ji_ticket_qty');
            }
            else
            {
                return DB::table('tickets')
                         ->where(function($q) use ($date)
                         {
                             $q->where('created_at', '>=', $date.' 00:00:00')
                               ->where('created_at', '<=', $date.' 23:59:59');
                         })
                         ->where(function($q)
                         {
                             $q->where('state', 13);  /// EN PLANTA
                         })
                    ///->where('plants_id', trim($plant))
                    ///->where('coverage_within', 1)
                         ->sum('t_m_tp_ji_t_m_tp_ji_ticket_qty');
            }
        }

        /**
         * Retorna la suma total de tickets para una fecha, estado y planta (Boca)
         *
         * @param $date
         *
         * @return mixed
         */
        public static function countTicketLocationPlant($date, $plant, $location)
        {

            return DB::table('tickets')
                     ->where(function($q) use ($date)
                     {
                         $q->where('created_at', '>=', $date.' 00:00:00')
                           ->where('created_at', '<=', $date.' 23:59:59');
                     })
                     ->where('plants_id', trim($plant))
                     ->where('state', $location)
                     ->count();
        }

        public static function getTicketLocationPlant($date, $plant)
        {

            return TicketModel::select()
                              ->whereBetween('created_at', [
                                  $date.' 00:00:00',
                                  $date.' 23:59:59',
                              ])
                              ->where('plants_id', $plant)
                              ->orderBy('created_at', 'desc')
                              ->limit(10)
                              ->get();
        }

        public static function allTicketsByUser($user_id = NULL, $date = NULL)
        {
            if(is_null($date) || ($date == ""))
            {
                return DB::table('tickets')
                         ->select('tickets.*', 'plants.addr_line_1')
                         ->join('plants_has_users', 'tickets.plants_id', '=', 'plants_has_users.plants_id')
                         ->join('plants', 'tickets.plants_id', '=', 'plants.id')
                         ->where('plants_has_users.view_vehicle', TRUE)
                         ->where('plants_has_users.users_id', $user_id)
                         ->where('tickets.created_at', '>=', date('Y-m-d').' 00:00:00')
                         ->where('tickets.created_at', '<=', date('Y-m-d').' 23:59:59')
                         ->whereNotNull('tickets.plants_id')
                         ->get();
            }
            else
            {
                return DB::table('tickets')
                         ->select('tickets.*', 'plants.addr_line_1')
                         ->join('plants_has_users', 'tickets.plants_id', '=', 'plants_has_users.plants_id')
                         ->join('plants', 'tickets.plants_id', '=', 'plants.id')
                         ->where('plants_has_users.view_vehicle', TRUE)
                         ->where('plants_has_users.users_id', $user_id)
                         ->where('tickets.created_at', '>=', $date.' 00:00:00')
                         ->where('tickets.created_at', '<=', $date.' 23:59:59')
                         ->whereNotNull('tickets.plants_id')
                         ->get();
            }
        }

        /**
         *  Se muestra el listado de tickets segun perfil del usuario para el dia y que cumplan las siguientes
         *  condiciones:
         *       1. que aun no esten cerrados.
         *       2. que no hayan sido eliminados.
         *       3. que sea del tipo de OBRA (5 = PAVIMENTOS)
         */
        public static function editAllTicketsByUser($user_id = NULL)
        {
            return DB::table('tickets')
                     ->select('tickets.*', 'plants.addr_line_1')
                     ->join('plants_has_users', 'tickets.plants_id', '=', 'plants_has_users.plants_id')
                     ->join('plants', 'tickets.plants_id', '=', 'plants.id')
                     ->join('service_pricing_worksheet', 'tickets.t_m_tp_sj_a_postal_code', '=', 'service_pricing_worksheet.jobid')
                     ->where('plants_has_users.view_vehicle', TRUE)
                     ->where('plants_has_users.users_id', $user_id)
                     ->where('tickets.created_at', '>=', date('Y-m-d').' 00:00:00')
                     ->where('tickets.created_at', '<=', date('Y-m-d').' 23:59:59')
                     ->where('tickets.state', '<', 13)
                     ->whereNull('tickets.deleted_at')
                     ->whereNotNull('tickets.plants_id')
                     ->where('service_pricing_worksheet.type_job', '=', 5)
                     ->get();
        }

        /**
         *  Se muestra el listado de tickets segun perfil del usuario para el dia y que cumplan las siguientes
         *  condiciones:
         *       1. que aun no esten cerrados.
         *       2. que no hayan sido eliminados.
         *       3. que sea del tipo de OBRA (5 = PAVIMENTOS)
         */
        public static function idEditAllTicketsByUser($user_id = NULL)
        {
            return DB::table('tickets')
                     ->join('plants_has_users', 'tickets.plants_id', '=', 'plants_has_users.plants_id')
                     ->join('plants', 'tickets.plants_id', '=', 'plants.id')
                     ->join('service_pricing_worksheet', 'tickets.t_m_tp_sj_a_postal_code', '=', 'service_pricing_worksheet.jobid')
                     ->where('plants_has_users.view_vehicle', TRUE)
                     ->where('plants_has_users.users_id', $user_id)
                     ->where('tickets.created_at', '>=', date('Y-m-d').' 00:00:00')
                     ->where('tickets.created_at', '<=', date('Y-m-d').' 23:59:59')
                     ->where('tickets.state', '<', 13)
                     ->whereNull('tickets.deleted_at')
                     ->whereNotNull('tickets.plants_id')
                     ->where('service_pricing_worksheet.type_job', '=', 5)
                     ->pluck('tickets.id')
                     ->toArray();
        }

        public static function coverageTicketsByUser($user_id = NULL, $date = NULL, $coverage_within = [])
        {
            if(is_null($date) || ($date == ""))
            {
                return DB::table('tickets')
                         ->select('tickets.*', 'plants.addr_line_1', 'tickets_status.*')
                         ->join('plants_has_users', 'tickets.plants_id', '=', 'plants_has_users.plants_id')
                         ->join('plants', 'tickets.plants_id', '=', 'plants.id')
                         ->join('tickets_status', 'tickets.id', '=', 'tickets_status.tickets_id')
                         ->where('plants_has_users.view_vehicle', TRUE)
                         ->where('plants_has_users.users_id', $user_id)
                         ->where('tickets.created_at', '>=', date('Y-m-d').' 00:00:00')
                         ->where('tickets.created_at', '<=', date('Y-m-d').' 23:59:59')
                         ->whereNotNull('tickets.plants_id')
                         ->whereIn('coverage_within', $coverage_within)
                         ->get();
            }
            else
            {
                return DB::table('tickets')
                         ->select('tickets.*', 'plants.addr_line_1', 'tickets_status.*')
                         ->join('plants_has_users', 'tickets.plants_id', '=', 'plants_has_users.plants_id')
                         ->join('plants', 'tickets.plants_id', '=', 'plants.id')
                         ->join('tickets_status', 'tickets.id', '=', 'tickets_status.tickets_id')
                         ->where('plants_has_users.view_vehicle', TRUE)
                         ->where('plants_has_users.users_id', $user_id)
                         ->where('tickets.created_at', '>=', $date.' 00:00:00')
                         ->where('tickets.created_at', '<=', $date.' 23:59:59')
                         ->whereNotNull('tickets.plants_id')
                         ->whereIn('coverage_within', $coverage_within)
                         ->get();
            }
        }


        public static function getTicketsByUser($user_id = NULL)
        {
            $tickesData = [];
            if(!is_null($user_id))
            {
                $tickesData = DB::select(DB::raw("SELECT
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
                if(!empty($tickesData))
                {
                    foreach($tickesData as $td)
                    {
                        $tickets     = DB::select(DB::raw("
                                                               SELECT
                                                                    t.*
                                                               FROM
                                                                    tickets AS t
                                                               WHERE
                                                                    t.plants_id = ".$td->id."
                                                               AND
                                                                    (
                                                                        t.created_at >='".date('Y-m-d')." 00:00:00'
                                                                     AND
                                                                        t.created_at <= '".date('Y-m-d')." 23:59:59'
                                                                    )
                                                               AND
                                                                    t.delete_geofence IS NULL 
                                                                    "));
                        $td->tickets = $tickets;
                    }
                }

                return $tickesData;

            }
        }

        public static function ticketsOutGeofence($date_from = NULL, $date_until = NULL, $array_plant = [])
        {
            return DB::table('tickets')
                     ->select('tickets.*', 'plants.addr_line_1', 'tickets_status.*')
                     ->join('plants', 'tickets.plants_id', '=', 'plants.id')
                     ->join('tickets_status', 'tickets.id', '=', 'tickets_status.tickets_id')
                     ->where('tickets.created_at', '>=', $date_from.' 00:00:00')
                     ->where('tickets.created_at', '<=', $date_until.' 23:59:59')
                     ->whereNotNull('tickets.plants_id')
                     ->whereIn('tickets.plants_id', $array_plant)
                     ->whereIn('tickets_status.job', [2])
                     ->orderBy('plants.addr_line_1', 'ASC')
                     ->get();
        }

        public static function useApplicationOnBoard($date_from = NULL, $date_until = NULL, $array_plant = [])
        {
            return DB::table('tickets')
                     ->select('tickets.vehicle_unit_code as mixer', 'tickets.t_m_tp_sd_a_full_address as planta', 'tickets.t_m_tp_ss_id as boca', 'tickets.t_m_tp_ji_ticket_code as ticket', 'tickets.t_m_tp_ji_t_m_tp_ji_ticket_qty as mts3', 'tickets.created_at as creado', 'tickets_status.unload_start as inicio_descarga', 'tickets.t_m_tp_sj_a_postal_code as obra', 'tickets.t_m_tp_sj_a_full_address as direccion', 'drivers.name as driver_name', 'drivers.last_name as driver_last_name', 'tickets.unload_button as uso_boton', 'tickets.vehicles_id', 'vehicles.drivers_id')
                     ->leftjoin('plants', 'tickets.plants_id', '=', 'plants.id')
                     ->leftjoin('tickets_status', 'tickets.id', '=', 'tickets_status.tickets_id')
                     ->leftjoin('vehicles', 'tickets.vehicles_id', '=', 'vehicles.id')
                     ->leftjoin('drivers', 'vehicles.drivers_id', '=', 'drivers.id')
                     ->where('tickets.created_at', '>=', $date_from.' 00:00:00')
                     ->where('tickets.created_at', '<=', $date_until.' 23:59:59')
                     ->whereNotNull('tickets.plants_id')
                     ->whereNull('tickets.deleted_at')
                     ->whereIn('tickets.plants_id', $array_plant)
                     ->get();
        }

        public static function ticketsRepeat($date_from = NULL, $date_until = NULL)
        {
            return DB::table('tickets')
                     ->select('tickets.id', 'tickets.t_m_tp_ji_ticket_code', 'tickets.t_m_tp_sj_a_postal_code')
                     ->where('tickets.created_at', '>=', $date_from.' 00:00:00')
                     ->where('tickets.created_at', '<=', $date_until.' 23:59:59')
                     ->whereNotNull('tickets.plants_id')
                ///->whereIn('tickets.plants_id', $array_plant)
                     ->orderBy('tickets.t_m_tp_ji_ticket_code', 'ASC')
                     ->get();
        }

    }
