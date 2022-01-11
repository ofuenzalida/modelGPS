<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\UserSmsTemplateModel as BaseUserSmsTemplateModel;

    class UserSmsTemplateModel extends BaseUserSmsTemplateModel
    {
        protected $fillable = [
            'user_id',
            'title',
            'message',
        ];
    }
