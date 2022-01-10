<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\FcmTokenModel as BaseFcmTokenModel;

    class FcmTokenModel extends BaseFcmTokenModel
    {
        protected $hidden = [
            'token',
        ];

        protected $fillable = [
            'user_id',
            'token',
        ];
    }
