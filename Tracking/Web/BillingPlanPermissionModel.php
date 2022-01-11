<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class BillingPlanPermissionModel extends Model
    {
        protected $connection   = 'mysql_tracking_web';
        protected $table        = 'billing_plan_permissions';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'plan_id' => 'int',
            'view'    => 'bool',
            'edit'    => 'bool',
            'remove'  => 'bool',
        ];

        protected $fillable = [
            'plan_id',
            'name',
            'view',
            'edit',
            'remove',
        ];

        public function billing_plan()
        {
            return $this->belongsTo(BillingPlan::class, 'plan_id');
        }
    }
