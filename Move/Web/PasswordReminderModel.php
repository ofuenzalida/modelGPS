<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\PasswordReminderModel as BasePasswordReminderModel;

    class PasswordReminderModel extends BasePasswordReminderModel
    {
        protected $hidden = [
            'token',
        ];

        protected $fillable = [
            'email',
            'token',
        ];
    }
