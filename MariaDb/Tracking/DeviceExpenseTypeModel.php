<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class DeviceExpenseTypeModel
     *
     * @property int                        $id
     * @property string                     $name
     * @property Carbon                     $created_at
     * @property Carbon                     $updated_at
     *
     * @property Collection|DeviceExpense[] $device_expenses
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class DeviceExpenseTypeModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'device_expense_types';

        protected $fillable = [
            'name',
        ];

        public function device_expenses()
        {
            return $this->hasMany(DeviceExpenseModel::class, 'type_id');
        }
    }
