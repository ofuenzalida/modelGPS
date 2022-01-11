<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Bi;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class HistoryTravelsSearchModel
     *
     * @property int                      $id
     * @property int|null                 $users_id
     * @property int|null                 $vehicles_id
     * @property Carbon|null              $start
     * @property Carbon|null              $end
     * @property Carbon|null              $created_at
     * @property Carbon|null              $updated_at
     * @property string|null              $deleted_at
     *
     * @property HistoryOrdersSearch|null $history_orders_search
     *
     * @package App\Models\Bsa\Move\GpsBsa\Bi
     */
    class HistoryTravelsSearchModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa_bi';
        protected $table      = 'history_travels_searches';

        protected $casts = [
            'users_id'    => 'int',
            'vehicles_id' => 'int',
        ];

        protected $dates = [
            'start',
            'end',
        ];

        protected $fillable = [
            'users_id',
            'vehicles_id',
            'start',
            'end',
        ];

        public function history_orders_search()
        {
            return $this->belongsTo(HistoryOrdersSearchModel::class, 'vehicles_id');
        }
    }
