<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\UserMapIconModel as BaseUserMapIconModel;

    class UserMapIconModel extends BaseUserMapIconModel
    {
        protected $fillable = [
            'user_id',
            'map_icon_id',
            'active',
            'name',
            'description',
            'coordinates',
        ];
    }
