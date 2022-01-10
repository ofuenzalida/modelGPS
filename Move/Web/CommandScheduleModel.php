<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\CommandScheduleModel as BaseCommandScheduleModel;

    class CommandScheduleModel extends BaseCommandScheduleModel
    {
        protected $fillable = [
            'user_id',
            'connection',
            'command',
            'parameters',
        ];
    }
