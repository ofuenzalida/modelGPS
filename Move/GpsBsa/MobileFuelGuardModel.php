<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class MobileFuelGuardModel
     *
     * @property int                          $id
     * @property string                       $rut
     * @property string                       $name
     * @property string                       $last_name
     * @property string|null                  $email
     * @property int                          $mobil_number
     * @property int                          $guards_id
     * @property Carbon|null                  $created_at
     * @property Carbon|null                  $updated_at
     * @property string|null                  $deleted_at
     *
     * @property Collection|MobileFuelLogin[] $mobile_fuel_logins
     * @property Collection|MobileFuelPump[]  $mobile_fuel_pumps
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class MobileFuelGuardModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'mobile_fuel_guard';

        protected $casts = [
            'mobil_number' => 'int',
            'guards_id'    => 'int',
        ];

        protected $fillable = [
            'rut',
            'name',
            'last_name',
            'email',
            'mobil_number',
            'guards_id',
        ];

        public function mobile_fuel_logins()
        {
            return $this->hasMany(MobileFuelLoginModel::class, 'guards_id');
        }

        public function mobile_fuel_pumps()
        {
            return $this->hasMany(MobileFuelPumpModel::class, 'guards_id');
        }
    }
