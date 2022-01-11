<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\SharingModel as BaseSharingModel;

    class SharingModel extends BaseSharingModel
    {
        protected $fillable = [
            'user_id',
            'name',
            'hash',
            'expiration_date',
            'active',
            'delete_after_expiration',
        ];
    }
