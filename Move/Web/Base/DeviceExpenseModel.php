<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Device;
    use App\Models\Bsa\Move\Web\DeviceExpenseType;
    use App\Models\Bsa\Move\Web\User;
    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class DeviceExpenseModel
     *
     * @property int                    $id
     * @property int|null               $user_id
     * @property int                    $device_id
     * @property int|null               $type_id
     * @property string                 $name
     * @property int                    $quantity
     * @property float                  $unit_cost
     * @property string|null            $supplier
     * @property string|null            $buyer
     * @property string|null            $additional
     * @property Carbon                 $date
     * @property Carbon                 $created_at
     * @property Carbon                 $updated_at
     *
     * @property Device                 $device
     * @property DeviceExpenseType|null $device_expense_type
     * @property User|null              $user
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class DeviceExpenseModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'device_expenses';

        protected $casts = [
            'user_id'   => 'int',
            'device_id' => 'int',
            'type_id'   => 'int',
            'quantity'  => 'int',
            'unit_cost' => 'float',
        ];

        protected $dates = [
            'date',
        ];

        public function device()
        {
            return $this->belongsTo(Device::class);
        }

        public function device_expense_type()
        {
            return $this->belongsTo(DeviceExpenseType::class, 'type_id');
        }

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
