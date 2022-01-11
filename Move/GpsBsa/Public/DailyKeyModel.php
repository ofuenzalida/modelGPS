<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class DailyKeyModel
     *
     * @property int    $id
     * @property string $text
     * @property Carbon $createdAt
     * @property Carbon $updatedAt
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class DailyKeyModel extends Model
    {
        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'daily_keys';
        public    $timestamps = FALSE;

        protected $dates = [
            'createdAt',
            'updatedAt',
        ];

        protected $fillable = [
            'text',
            'createdAt',
            'updatedAt',
        ];
    }
