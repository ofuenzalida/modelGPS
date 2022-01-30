<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class TimezonesDstModel
     *
     * @property int         $id
     * @property string|null $country
     * @property string|null $from_period
     * @property string|null $from_time
     * @property string|null $to_period
     * @property string|null $to_time
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class TimezonesDstModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'timezones_dst';
        public    $timestamps = FALSE;

        protected $fillable = [
            'country',
            'from_period',
            'from_time',
            'to_period',
            'to_time',
        ];
    }
