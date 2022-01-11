<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\MobileOnBoard;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class SoModel
     *
     * @property int         $id
     * @property int         $vehicles_id
     * @property int|null    $plants_id
     * @property int|null    $drivers_id
     * @property string|null $latitude
     * @property string|null $longitude
     * @property string|null $description
     * @property string|null $type_message
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     *
     * @property Login|null  $login
     *
     * @package App\Models\Bsa\Move\GpsBsa\MobileOnBoard
     */
    class SoModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa_mobile_on_board';
        protected $table      = 'sos';

        protected $casts = [
            'vehicles_id' => 'int',
            'plants_id'   => 'int',
            'drivers_id'  => 'int',
        ];

        protected $fillable = [
            'vehicles_id',
            'plants_id',
            'drivers_id',
            'latitude',
            'longitude',
            'description',
            'type_message',
        ];

        public function login()
        {
            return $this->belongsTo(LoginModel::class, 'drivers_id')
                        ->where('logins.id', '=', 'sos.drivers_id')
                        ->where('logins.id', '=', 'sos.drivers_id');
        }
    }
