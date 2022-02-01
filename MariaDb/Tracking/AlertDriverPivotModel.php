<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class AlertDriverPivotModel
     *
     * @property int        $alert_id
     * @property int        $driver_id
     *
     * @property Alert      $alert
     * @property UserDriver $user_driver
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class AlertDriverPivotModel extends Model
    {
        protected $connection   = 'mysql_bsa_tracking';
        protected $table        = 'alert_driver_pivot';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'alert_id'  => 'int',
            'driver_id' => 'int',
        ];

        protected $fillable = [
            'alert_id',
            'driver_id',
        ];

        public function alert()
        {
            return $this->belongsTo(AlertModel::class);
        }

        public function user_driver()
        {
            return $this->belongsTo(UserDriverModel::class, 'driver_id');
        }
    }
