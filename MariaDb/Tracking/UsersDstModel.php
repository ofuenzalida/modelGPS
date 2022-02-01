<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class UsersDstModel
     *
     * @property int         $user_id
     * @property int|null    $country_id
     * @property string      $type
     * @property string|null $date_from
     * @property string|null $date_to
     * @property string|null $month_from
     * @property string|null $week_pos_from
     * @property string|null $week_day_from
     * @property string|null $time_from
     * @property string|null $month_to
     * @property string|null $week_pos_to
     * @property string|null $week_day_to
     * @property string|null $time_to
     *
     * @property User        $user
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class UsersDstModel extends Model
    {
        protected $connection   = 'mysql_bsa_tracking';
        protected $table        = 'users_dst';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'user_id'    => 'int',
            'country_id' => 'int',
        ];

        protected $fillable = [
            'country_id',
            'date_from',
            'date_to',
            'month_from',
            'week_pos_from',
            'week_day_from',
            'time_from',
            'month_to',
            'week_pos_to',
            'week_day_to',
            'time_to',
        ];

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }
    }
