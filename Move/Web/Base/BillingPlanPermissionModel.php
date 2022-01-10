<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\BillingPlan;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class BillingPlanPermissionModel
     *
     * @property int         $plan_id
     * @property string      $name
     * @property bool        $view
     * @property bool        $edit
     * @property bool        $remove
     *
     * @property BillingPlan $billing_plan
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class BillingPlanPermissionModel extends Model
    {
        protected $connection   = 'mysql_bsa_move_web';
        protected $table        = 'billing_plan_permissions';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'plan_id' => 'int',
            'view'    => 'bool',
            'edit'    => 'bool',
            'remove'  => 'bool',
        ];

        public function billing_plan()
        {
            return $this->belongsTo(BillingPlan::class, 'plan_id');
        }
    }
