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
     * Class VehiclesInformationModel
     *
     * @property int               $id
     * @property string|null       $patent
     * @property string|null       $assignment
     * @property Carbon|null       $created_at
     * @property Carbon|null       $updated_at
     * @property string|null       $deleted_at
     *
     * @property Collection|Load[] $loads
     *
     * @package App\Models\Bsa\Move\GpsBsa\MobileFuel
     */
    class VehiclesInformationModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa_mobile_fuel';
        protected $table      = 'vehicles_informations';

        protected $fillable = [
            'patent',
            'assignment',
        ];

        public function loads()
        {
            return $this->hasMany(LoadModel::class, 'vehicles_informations_id');
        }
    }
