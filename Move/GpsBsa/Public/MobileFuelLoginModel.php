<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class MobileFuelLoginModel
     *
     * @property int             $id
     * @property Carbon          $login_date
     * @property float           $fuel_detail_begin
     * @property float           $fuel_detail_exit
     * @property int             $guards_id
     * @property Carbon|null     $created_at
     * @property Carbon|null     $updated_at
     * @property string|null     $deleted_at
     *
     * @property MobileFuelGuard $mobile_fuel_guard
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class MobileFuelLoginModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'mobile_fuel_login';

        protected $casts = [
            'fuel_detail_begin' => 'float',
            'fuel_detail_exit'  => 'float',
            'guards_id'         => 'int',
        ];

        protected $dates = [
            'login_date',
        ];

        protected $fillable = [
            'login_date',
            'fuel_detail_begin',
            'fuel_detail_exit',
            'guards_id',
        ];

        public function mobile_fuel_guard()
        {
            return $this->belongsTo(MobileFuelGuard::class, 'guards_id');
        }
    }
