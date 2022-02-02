<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa\MobileFuel;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class GuardModel
     *
     * @property int         $id
     * @property string      $guide
     * @property float       $liters
     * @property int         $guards_id
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     * @property int|null    $plants_id
     * @property int|null    $pumps_id
     *
     * @property Guard       $guard
     * @property Input|null  $input
     * @property Pump|null   $pump
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa\MobileFuel
     */
    class GuardModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'mobile_fuel.guards';

        protected $casts = [

        ];

        protected $fillable = [

        ];

    }
