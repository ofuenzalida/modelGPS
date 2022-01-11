<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class DeviceMovementsHistoryModel
     *
     * @property int         $id
     * @property string|null $truck_code
     * @property string|null $truck_status
     * @property string|null $command_status_map
     * @property Carbon|null $date
     * @property int|null    $num_guia
     * @property string|null $plant_code
     * @property string|null $work_address
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class DeviceMovementsHistoryModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'device_movements_history';

        protected $casts = [
            'num_guia' => 'int',
        ];

        protected $dates = [
            'date',
        ];

        protected $fillable = [
            'truck_code',
            'truck_status',
            'command_status_map',
            'date',
            'num_guia',
            'plant_code',
            'work_address',
        ];
    }
