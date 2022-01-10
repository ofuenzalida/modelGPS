<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\BillingPlan;
    use App\Models\Bsa\Move\Web\User;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class SubscriptionModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'subscriptions';

        protected $casts = [
            'billing_plan_id' => 'int',
            'user_id'         => 'int',
            'active'          => 'bool',
        ];

        protected $dates = [
            'expiration_date',
        ];

        public function billing_plan()
        {
            return $this->belongsTo(BillingPlan::class);
        }

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
