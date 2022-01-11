<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\MobileMove;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class DailyKeyModel
     *
     * @property int         $id
     * @property Carbon|null $day
     * @property string|null $key
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     *
     * @package App\Models\Bsa\Move\GpsBsa\MobileMove
     */
    class DailyKeyModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa_mobile_move';
        protected $table      = 'daily_keys';

        protected $dates = [
            'day',
        ];

        protected $fillable = [
            'day',
            'key',
        ];
    }
