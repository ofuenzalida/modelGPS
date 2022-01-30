<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class BillingPlanModel
     *
     * @property int                       $id
     * @property string                    $title
     * @property float                     $price
     * @property int                       $objects
     * @property string                    $duration_type
     * @property int                       $duration_value
     * @property int                       $days
     * @property bool|null                 $visible
     *
     * @property BillingPlanPermission     $billing_plan_permission
     * @property Collection|Subscription[] $subscriptions
     * @property Collection|User[]         $users
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class BillingPlanModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'billing_plans';
        public    $timestamps = FALSE;

        protected $casts = [
            'price'          => 'float',
            'objects'        => 'int',
            'duration_value' => 'int',
            'days'           => 'int',
            'visible'        => 'bool',
        ];

        protected $fillable = [
            'title',
            'price',
            'objects',
            'duration_type',
            'duration_value',
            'days',
            'visible',
        ];

        public function billing_plan_permission()
        {
            return $this->hasOne(BillingPlanPermissionModel::class, 'plan_id');
        }

        public function subscriptions()
        {
            return $this->hasMany(SubscriptionModel::class);
        }

        public function users()
        {
            return $this->hasMany(UserModel::class);
        }
    }
