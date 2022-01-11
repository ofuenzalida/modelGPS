<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\SensorGroup;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class SensorGroupSensorModel
     *
     * @property int         $id
     * @property int         $group_id
     * @property string      $name
     * @property string      $type
     * @property string|null $tag_name
     * @property bool        $add_to_history
     * @property string|null $on_value
     * @property string|null $off_value
     * @property string|null $shown_value_by
     * @property string|null $fuel_tank_name
     * @property string|null $full_tank
     * @property string|null $full_tank_value
     * @property string|null $min_value
     * @property string|null $max_value
     * @property string|null $formula
     * @property string|null $odometer_value_by
     * @property float|null  $odometer_value
     * @property string      $odometer_value_unit
     * @property string|null $temperature_max
     * @property string|null $temperature_max_value
     * @property string|null $temperature_min
     * @property string|null $temperature_min_value
     * @property string|null $value
     * @property int         $value_formula
     * @property bool        $show_in_popup
     * @property string|null $unit_of_measurement
     * @property string|null $on_tag_value
     * @property string|null $off_tag_value
     * @property int|null    $on_type
     * @property int|null    $off_type
     * @property string|null $calibrations
     *
     * @property SensorGroup $sensor_group
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class SensorGroupSensorModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'sensor_group_sensors';
        public    $timestamps = FALSE;

        protected $casts = [
            'group_id'       => 'int',
            'add_to_history' => 'bool',
            'odometer_value' => 'float',
            'value_formula'  => 'int',
            'show_in_popup'  => 'bool',
            'on_type'        => 'int',
            'off_type'       => 'int',
        ];

        public function sensor_group()
        {
            return $this->belongsTo(SensorGroup::class, 'group_id');
        }
    }
