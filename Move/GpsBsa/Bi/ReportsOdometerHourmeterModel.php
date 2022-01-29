<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Bi;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class ReportsOdometerHourmeterModel
     *
     * @property int                      $id
     * @property Carbon                   $date
     * @property int|null                 $vehicles_id
     * @property float|null               $odometer
     * @property int|null                 $hourmeter
     * @property Carbon|null              $created_at
     * @property Carbon|null              $updated_at
     * @property string|null              $deleted_at
     *
     * @property HistoryOrdersSearch|null $history_orders_search
     *
     * @package App\Models\Bsa\Move\GpsBsa\Bi
     */
    class ReportsOdometerHourmeterModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa_bi';
        protected $table      = 'reports_odometer_hourmeter';

        protected $casts = [
            'vehicles_id' => 'int',
            'odometer'    => 'float',
            'hourmeter'   => 'int',
        ];

        protected $dates = [
            'date',
        ];

        protected $fillable = [
            'date',
            'vehicles_id',
            'odometer',
            'hourmeter',
        ];

        public function history_orders_search()
        {
            return $this->belongsTo(HistoryOrdersSearchModel::class, 'vehicles_id');
        }
    }
