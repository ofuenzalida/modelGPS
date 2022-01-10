<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\SubscriptionModel as BaseSubscriptionModel;

    class SubscriptionModel extends BaseSubscriptionModel
    {
        protected $fillable = [
            'billing_plan_id',
            'user_id',
            'gateway',
            'gateway_id',
            'expiration_date',
            'active',
        ];
    }
