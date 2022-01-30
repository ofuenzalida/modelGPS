<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class SubscriptionModel
     *
     * @property int              $id
     * @property int|null         $billing_plan_id
     * @property int|null         $user_id
     * @property string           $gateway
     * @property string           $gateway_id
     * @property Carbon|null      $expiration_date
     * @property bool             $active
     * @property Carbon           $created_at
     * @property Carbon           $updated_at
     *
     * @property BillingPlan|null $billing_plan
     * @property User|null        $user
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class SubscriptionModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'subscriptions';

        protected $casts = [
            'billing_plan_id' => 'int',
            'user_id'         => 'int',
            'active'          => 'bool',
        ];

        protected $dates = [
            'expiration_date',
        ];

        protected $fillable = [
            'billing_plan_id',
            'user_id',
            'gateway',
            'gateway_id',
            'expiration_date',
            'active',
        ];

        public function billing_plan()
        {
            return $this->belongsTo(BillingPlanModel::class);
        }

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }
    }
