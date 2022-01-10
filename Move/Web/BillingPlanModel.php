<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\BillingPlanModel as BaseBillingPlanModel;

    class BillingPlanModel extends BaseBillingPlanModel
    {
        protected $fillable = [
            'title',
            'price',
            'objects',
            'duration_type',
            'duration_value',
            'days',
            'visible',
        ];
    }
