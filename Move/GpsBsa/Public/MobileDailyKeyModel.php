<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class MobileDailyKeyModel
     *
     * @property int         $id
     * @property Carbon|null $day
     * @property string|null $key
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class MobileDailyKeyModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'mobile_daily_keys';

        protected $dates = [
            'day',
        ];

        protected $fillable = [
            'day',
            'key',
        ];
    }
