<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa\Report;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class TicketsDuplicateModel
     *
     * @property int                  $id
     * @property int|null             $tickets_id
     * @property string|null          $id_ticket
     * @property int|null             $signal_unit_code
     * @property int|null             $vehicle_unit_code
     * @property Carbon|null          $t_date_time
     * @property Carbon|null          $t_utc_date_time
     * @property string|null          $t_category
     * @property string|null          $t_type
     * @property string|null          $t_subtype
     * @property string|null          $t_origin
     * @property Carbon|null          $t_order_date
     * @property int|null             $t_order_code
     * @property int|null             $t_m_tp_ss_id
     * @property string|null          $t_m_tp_ss_type
     * @property int|null             $t_m_tp_ss_radius
     * @property string|null          $t_m_tp_ss_radius_unit_of_measure
     * @property string|null          $t_m_tp_ss_g_latitude
     * @property string|null          $t_m_tp_ss_g_latitude_hemisphere
     * @property string|null          $t_m_tp_ss_g_longitude
     * @property string|null          $t_m_tp_ss_g_longitude_hemisphere
     * @property int|null             $t_m_tp_ss_g_satellites
     * @property int|null             $t_m_tp_ss_g_heading
     * @property int|null             $t_m_tp_ss_g_antenna
     * @property int|null             $t_m_tp_ss_g_speed
     * @property string|null          $t_m_tp_ss_g_speed_unit_of_measure
     * @property string|null          $t_m_tp_ss_a_street
     * @property string|null          $t_m_tp_ss_a_city
     * @property string|null          $t_m_tp_ss_a_state_province
     * @property string|null          $t_m_tp_ss_a_postal_code
     * @property int|null             $t_m_tp_ss_a_country
     * @property string|null          $t_m_tp_ss_a_full_address
     * @property string|null          $t_m_tp_sj_id
     * @property string|null          $t_m_tp_sj_type
     * @property int|null             $t_m_tp_sj_radius
     * @property string|null          $t_m_tp_sj_radius_unit_of_measure
     * @property string|null          $t_m_tp_sj_g_latitude
     * @property string|null          $t_m_tp_sj_g_latitude_hemisphere
     * @property string|null          $t_m_tp_sj_g_longitude
     * @property string|null          $t_m_tp_sj_g_longitude_hemisphere
     * @property int|null             $t_m_tp_sj_g_satellites
     * @property int|null             $t_m_tp_sj_g_heading
     * @property int|null             $t_m_tp_sj_g_antenna
     * @property int|null             $t_m_tp_sj_g_speed
     * @property string|null          $t_m_tp_sj_g_speed_unit_of_measure
     * @property string|null          $t_m_tp_sj_a_street
     * @property string|null          $t_m_tp_sj_a_city
     * @property string|null          $t_m_tp_sj_a_state_province
     * @property int|null             $t_m_tp_sj_a_postal_code
     * @property string|null          $t_m_tp_sj_a_country
     * @property string|null          $t_m_tp_sj_a_full_address
     * @property int|null             $t_m_tp_sd_id
     * @property string|null          $t_m_tp_sd_type
     * @property int|null             $t_m_tp_sd_radius
     * @property string|null          $t_m_tp_sd_radius_unit_of_measure
     * @property string|null          $t_m_tp_sd_g_latitude
     * @property string|null          $t_m_tp_sd_g_latitude_hemisphere
     * @property string|null          $t_m_tp_sd_g_longitude
     * @property string|null          $t_m_tp_sd_g_longitude_hemisphere
     * @property int|null             $t_m_tp_sd_g_satellites
     * @property int|null             $t_m_tp_sd_g_heading
     * @property int|null             $t_m_tp_sd_g_antenna
     * @property int|null             $t_m_tp_sd_g_speed
     * @property string|null          $t_m_tp_sd_g_speed_unit_of_measure
     * @property string|null          $t_m_tp_sd_a_street
     * @property string|null          $t_m_tp_sd_a_city
     * @property string|null          $t_m_tp_sd_a_state_province
     * @property int|null             $t_m_tp_sd_a_postal_code
     * @property string|null          $t_m_tp_sd_a_country
     * @property string|null          $t_m_tp_sd_a_full_address
     * @property int|null             $t_m_tp_ji_order_date
     * @property int|null             $t_m_tp_ji_order_code
     * @property int|null             $t_m_tp_ji_ticket_code
     * @property float|null           $t_m_tp_ji_t_m_tp_ji_ticket_qty
     * @property string|null          $t_m_tp_ji_ticket_quantity_uom_ISO_CODE
     * @property int|null             $gps_track_msg_inbound_new_id
     * @property Carbon|null          $created_at
     * @property Carbon|null          $updated_at
     * @property string|null          $deleted_at
     *
     * @property VehicleWorkshop|null $vehicle_workshop
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa\Report
     */
    class TicketsDuplicateModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'report.tickets_duplicates';

        protected $casts = [
            'tickets_id'                     => 'int',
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
            'gps_track_msg_inbound_new_id'   => 'int',
        ];

        protected $dates = [
            't_date_time',
            't_utc_date_time',
            't_order_date',
        ];

        protected $fillable = [
            'tickets_id',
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
            'gps_track_msg_inbound_new_id',
        ];

        public function vehicle_workshop()
        {
            return $this->belongsTo(VehicleWorkshopModel::class, 'tickets_id');
        }
    }
