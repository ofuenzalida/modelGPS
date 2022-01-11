<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class DeviceExpenseTypeModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'device_expense_types';

        protected $fillable = [
            'name',
        ];

        public function device_expenses()
        {
            return $this->hasMany(DeviceExpense::class, 'type_id');
        }
    }
