<?php

    namespace App\Models\Bsa\Move\GpsBsa;

    use App\Models\Bsa\Move\GpsBsa\Base\DeviceModel as BaseDeviceModel;
    use DB;

    class DeviceModel extends BaseDeviceModel
    {
        protected $fillable = [
            'id_device',
            'imei',
            'fracttal_send_hours',
            'fracttal_send_kms',
            'is_active_tg20_command',
            'purchase_lot',
            'description',
            'devices_icons_id',
            'vehicles_id',
            'serial',
            'firmware',
            'sensor_unload',
        ];

        public static function getAllDeviceVehicle()
        {
            return DB::connection("pgsql_bsa_move_gps_bsa")
                     ->select(DB::raw("
                  SELECT
                    d.id_device, d.imei, v.truck_code, v.device_time_local, v.signl_unit_code, v.name, v.operator, v.id,
                       (SELECT count(vwt2.id) FROM report.vehicle_workshop_ticket vwt2 WHERE vwt2.vehicles_id = v.id) as total_ticket_lost_due_to_failure
                FROM
                    public.devices d
                LEFT JOIN   
                    public.vehicles v
                ON 
                    (d.id_device = v.device_id)
                WHERE
                    v.device_id IS NOT NULL
            "));
        }
    }



