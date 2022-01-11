<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class DeviceFuelMeasurementModel
     *
     * @property int                 $id
     * @property string              $title
     * @property string              $fuel_title
     * @property string              $distance_title
     * @property string              $lang
     * @property Carbon              $created_at
     * @property Carbon              $updated_at
     *
     * @property Collection|Device[] $devices
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class DeviceFuelMeasurementModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'device_fuel_measurements';

        protected $fillable = [
            'title',
            'fuel_title',
            'distance_title',
            'lang',
        ];

        public function devices()
        {
            return $this->hasMany(Device::class, 'fuel_measurement_id');
        }
    }
