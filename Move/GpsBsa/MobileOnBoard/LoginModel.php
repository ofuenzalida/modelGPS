<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\MobileOnBoard;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class LoginModel
     *
     * @property int         $id
     * @property Carbon      $login_date
     * @property string      $latitude
     * @property string      $longitude
     * @property int         $state
     * @property int         $drivers_id
     * @property int|null    $plants_id
     * @property int         $vehicles_id
     * @property int|null    $record_type
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     *
     * @property Login       $login
     *
     * @package App\Models\Bsa\Move\GpsBsa\MobileOnBoard
     */
    class LoginModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa_mobile_on_board';
        protected $table      = 'logins';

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
