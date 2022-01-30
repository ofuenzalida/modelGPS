<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa\MobileMove;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class LoginModel
     *
     * @property int         $id
     * @property Carbon|null $login_date
     * @property string      $latitude
     * @property string      $longitude
     * @property int|null    $state
     * @property int|null    $drivers_id
     * @property int|null    $plants_id
     * @property int         $vehicles_id
     * @property int|null    $record_type
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     *
     * @property Login       $login
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa\MobileMove
     */
    class LoginModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'mobile_move.logins';

        protected $casts = [
            'state'       => 'int',
            'drivers_id'  => 'int',
            'plants_id'   => 'int',
            'vehicles_id' => 'int',
            'record_type' => 'int',
        ];

        protected $dates = [
            'login_date',
        ];

        protected $fillable = [
            'login_date',
            'latitude',
            'longitude',
            'state',
            'drivers_id',
            'plants_id',
            'vehicles_id',
            'record_type',
        ];

        public function login()
        {
            return $this->belongsTo(LoginModel::class, 'vehicles_id')
                        ->where('logins.id', '=', 'logins.vehicles_id')
                        ->where('logins.id', '=', 'logins.vehicles_id');
        }
    }
