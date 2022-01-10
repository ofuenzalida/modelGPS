<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\UserPermissionModel as BaseUserPermissionModel;

    class UserPermissionModel extends BaseUserPermissionModel
    {
        protected $fillable = [
            'user_id',
            'name',
            'view',
            'edit',
            'remove',
        ];
    }
