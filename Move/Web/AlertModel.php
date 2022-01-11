<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\AlertModel as BaseAlertModel;

    class AlertModel extends BaseAlertModel
    {
        protected $fillable = [
            'user_id',
            'active',
            'name',
            'type',
            'schedules',
            'notifications',
            'data',
        ];
    }
