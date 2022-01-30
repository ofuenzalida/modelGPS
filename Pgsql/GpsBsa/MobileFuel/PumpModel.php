<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa\MobileFuel;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class PumpModel
     *
     * @property int                $id
     * @property string|null        $name
     * @property int|null           $plants_id
     * @property Carbon|null        $created_at
     * @property Carbon|null        $updated_at
     * @property string|null        $deleted_at
     *
     * @property Input|null         $input
     * @property Collection|Load[]  $loads
     * @property Collection|Input[] $inputs
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa\MobileFuel
     */
    class PumpModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'mobile_fuel.pumps';

        protected $casts = [
            'plants_id' => 'int',
        ];

        protected $fillable = [
            'name',
            'plants_id',
        ];

        public function input()
        {
            return $this->belongsTo(InputModel::class, 'plants_id');
        }

        public function loads()
        {
            return $this->hasMany(LoadModel::class, 'pumps_id');
        }

        public function inputs()
        {
            return $this->hasMany(InputModel::class, 'pumps_id');
        }
    }
