<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\CommandScheduleDeviceModel as BaseCommandScheduleDeviceModel;

    class CommandScheduleDeviceModel extends BaseCommandScheduleDeviceModel
    {
        protected $fillable = [
            'command_schedule_id',
            'device_id',
        ];
    }
