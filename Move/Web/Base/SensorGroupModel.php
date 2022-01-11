<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\SensorGroupSensor;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class SensorGroupModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'sensor_groups';
        public    $timestamps = FALSE;

        protected $casts = [
            'count' => 'int',
        ];

        public function sensor_group_sensors()
        {
            return $this->hasMany(SensorGroupSensor::class, 'group_id');
        }
    }
