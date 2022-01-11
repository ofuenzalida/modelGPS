<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\MobileFuel;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class InputModel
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
     * @property Guard|null  $guard
     * @property Pump|null   $pump
     *
     * @package App\Models\Bsa\Move\GpsBsa\MobileFuel
     */
    class InputModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa_mobile_fuel';
        protected $table      = 'inputs';

        protected $casts = [
            'liters'    => 'float',
            'guards_id' => 'int',
            'plants_id' => 'int',
            'pumps_id'  => 'int',
        ];

        protected $fillable = [
            'guide',
            'liters',
            'guards_id',
            'plants_id',
            'pumps_id',
        ];

        public function guard()
        {
            return $this->belongsTo(GuardModel::class, 'plants_id');
        }

        public function pump()
        {
            return $this->belongsTo(PumpModel::class, 'pumps_id');
        }
    }
