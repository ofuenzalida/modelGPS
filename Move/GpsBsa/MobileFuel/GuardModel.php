<?php


    namespace App\Models\Bsa\Move\GpsBsa\MobileFuel;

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
     *
     * @package App\Models\Bsa\Move\GpsBsa\MobileFuel
     */
    class GuardModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa_mobile_fuel';
        protected $table      = 'guards';

        protected $casts = [];

        protected $fillable = [

        ];

    }
