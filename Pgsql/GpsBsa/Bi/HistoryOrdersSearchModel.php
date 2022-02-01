<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa\Bi;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class HistoryOrdersSearchModel
     *
     * @property int                      $id
     * @property int|null                 $users_id
     * @property int|null                 $tickets_id
     * @property Carbon|null              $created_at
     * @property Carbon|null              $updated_at
     * @property string|null              $deleted_at
     *
     * @property HistoryOrdersSearch|null $history_orders_search
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa\Bi
     */
    class HistoryOrdersSearchModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'bi.history_orders_searches';

        protected $casts = [
            'users_id'   => 'int',
            'tickets_id' => 'int',
        ];

        protected $fillable = [
            'users_id',
            'tickets_id',
        ];

        public function history_orders_search()
        {
            return $this->belongsTo(HistoryOrdersSearchModel::class, 'tickets_id');
        }
    }
