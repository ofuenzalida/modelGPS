<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class BillingPlanModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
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
            return $this->hasOne(BillingPlanPermission::class, 'plan_id');
        }

        public function subscriptions()
        {
            return $this->hasMany(Subscription::class);
        }

        public function users()
        {
            return $this->hasMany(User::class);
        }
    }
