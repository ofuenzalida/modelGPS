<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\MobileFuel;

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
     * @property Guard|null         $guard
     * @property Collection|Load[]  $loads
     * @property Collection|Input[] $inputs
     *
     * @package App\Models\Bsa\Move\GpsBsa\MobileFuel
     */
    class PumpModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa_mobile_fuel';
        protected $table      = 'pumps';

        protected $casts = [
            'plants_id' => 'int',
        ];

        protected $fillable = [
            'name',
            'plants_id',
        ];

        public function guard()
        {
            return $this->belongsTo(GuardModel::class, 'plants_id');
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
