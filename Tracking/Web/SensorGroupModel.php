<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class SensorGroupModel
     *
     * @property int                            $id
     * @property string                         $title
     * @property int                            $count
     *
     * @property Collection|SensorGroupSensor[] $sensor_group_sensors
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class SensorGroupModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'sensor_groups';
        public    $timestamps = FALSE;

        protected $casts = [
            'count' => 'int',
        ];

        protected $fillable = [
            'title',
            'count',
        ];

        public function sensor_group_sensors()
        {
            return $this->hasMany(SensorGroupSensor::class, 'group_id');
        }
    }
