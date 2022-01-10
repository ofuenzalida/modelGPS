<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\UserGprsTemplateModel as BaseUserGprsTemplateModel;

    class UserGprsTemplateModel extends BaseUserGprsTemplateModel
    {
        protected $fillable = [
            'user_id',
            'title',
            'message',
            'protocol',
        ];
    }
