<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa\MobileFuel;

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
     * @property Guard       $guard
     * @property Input|null  $input
     * @property Pump|null   $pump
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa\MobileFuel
     */
    class InputModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'mobile_fuel.inputs';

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

        public function guardModel()
        {
            return $this->belongsTo(GuardModel::class, 'guards_id');
        }

        public function input()
        {
            return $this->belongsTo(InputModel::class, 'plants_id');
        }

        public function pump()
        {
            return $this->belongsTo(PumpModel::class, 'pumps_id');
        }
    }
