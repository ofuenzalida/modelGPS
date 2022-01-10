<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\UserDriverModel as BaseUserDriverModel;

    class UserDriverModel extends BaseUserDriverModel
    {
        protected $fillable = [
            'user_id',
            'device_id',
            'device_port',
            'name',
            'rfid',
            'phone',
            'email',
            'description',
        ];
    }
