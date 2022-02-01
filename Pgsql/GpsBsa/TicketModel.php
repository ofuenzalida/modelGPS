<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa;

    use Carbon\Carbon;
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

        public function tickets_statuses()
        {
            return $this->hasMany(TicketsStatusModel::class, 'tickets_id');
        }

        public function tickets_x_geofences()
        {
            return $this->hasMany(TicketsXGeofenceModel::class);
        }

        public function tickets_movements()
        {
            return $this->hasMany(TicketsMovementModel::class, 'tickets_id');
        }
    }
