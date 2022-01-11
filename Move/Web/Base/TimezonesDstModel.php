<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class TimezonesDstModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'timezones_dst';
        public    $timestamps = FALSE;
    }
