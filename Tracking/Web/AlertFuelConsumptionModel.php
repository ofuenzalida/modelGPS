<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class AlertFuelConsumptionModel
     *
     * @property int        $id
     * @property int|null   $alert_id
     * @property int        $quantity
     * @property int        $fuel_type
     * @property Carbon     $from
     * @property Carbon     $to
     * @property bool       $done
     * @property Carbon     $created_at
     * @property Carbon     $updated_at
     *
     * @property Alert|null $alert
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class AlertFuelConsumptionModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'alert_fuel_consumption';

        protected $casts = [
            'alert_id'  => 'int',
            'quantity'  => 'int',
            'fuel_type' => 'int',
            'done'      => 'bool',
        ];

        protected $dates = [
            'from',
            'to',
        ];

        protected $fillable = [
            'alert_id',
            'quantity',
            'fuel_type',
            'from',
            'to',
            'done',
        ];

        public function alert()
        {
            return $this->belongsTo(Alert::class);
        }
    }
