<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class ToolsBatteryOffHistoryModel
     *
     * @property int         $id
     * @property string|null $truck_code
     * @property string|null $plant_name
     * @property int|null    $vehicles_id
     * @property Carbon|null $date
     * @property int|null    $count_off
     * @property int|null    $count_off_on
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     * @property int|null    $plants_id
     *
     * @property Plant|null  $plant
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class ToolsBatteryOffHistoryModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'tools_battery_off_history';

        protected $casts = [
            'vehicles_id'  => 'int',
            'count_off'    => 'int',
            'count_off_on' => 'int',
            'plants_id'    => 'int',
        ];

        protected $dates = [
            'date',
        ];

        protected $fillable = [
            'truck_code',
            'plant_name',
            'vehicles_id',
            'date',
            'count_off',
            'count_off_on',
            'plants_id',
        ];

        public function plant()
        {
            return $this->belongsTo(Plant::class, 'plants_id');
        }
    }
