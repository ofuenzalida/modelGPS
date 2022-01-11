<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\BillingPlanPermissionModel as BaseBillingPlanPermissionModel;

    class BillingPlanPermissionModel extends BaseBillingPlanPermissionModel
    {
        protected $fillable = [
            'plan_id',
            'name',
            'view',
            'edit',
            'remove',
        ];
    }
