<?php

    namespace App\Models\Bsa\Move\GpsBsa\Report;

    use App\Models\Bsa\Move\GpsBsa\Report\Base\VehicleWorkshopTicketModel as BaseVehicleWorkshopTicketModel;

    class VehicleWorkshopTicketModel extends BaseVehicleWorkshopTicketModel
    {
        protected $fillable = [
            'vehicles_id',
            'workshops_id',
            'origin_plants_id',
            'plants_id',
            'drivers_id',
            'tickets_id',
            'latitude',
            'longitude',
            'device_time_local',
        ];
    }
