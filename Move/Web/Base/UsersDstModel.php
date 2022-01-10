<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\User;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class UsersDstModel extends Model
    {
        protected $connection   = 'mysql_bsa_move_web';
        protected $table        = 'users_dst';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'user_id'    => 'int',
            'country_id' => 'int',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
