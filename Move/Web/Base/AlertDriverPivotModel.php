<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Alert;
    use App\Models\Bsa\Move\Web\UserDriver;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class AlertDriverPivotModel extends Model
    {
        protected $connection   = 'mysql_bsa_move_web';
        protected $table        = 'alert_driver_pivot';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'alert_id'  => 'int',
            'driver_id' => 'int',
        ];

        public function alert()
        {
            return $this->belongsTo(Alert::class);
        }

        public function user_driver()
        {
            return $this->belongsTo(UserDriver::class, 'driver_id');
        }
    }
