<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class VehiclesTypeModel
     *
     * @property int                       $id
     * @property string                    $name
     * @property string|null               $description
     * @property Carbon|null               $created_at
     * @property Carbon|null               $updated_at
     * @property string|null               $deleted_at
     *
     * @property Collection|VehiclesRent[] $vehicles_rents
     * @property Collection|VehiclesBulk[] $vehicles_bulks
     * @property Collection|Vehicle[]      $vehicles
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class VehiclesTypeModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'vehicles_type';

        protected $fillable = [
            'name',
            'description',
        ];

        public function vehicles_rents()
        {
            return $this->hasMany(VehiclesRentModel::class, 'vehicles_types_id');
        }

        public function vehicles_bulks()
        {
            return $this->hasMany(VehiclesBulkModel::class, 'vehicles_types_id');
        }

        public function vehicles()
        {
            return $this->hasMany(VehicleModel::class, 'truck_type_id');
        }
    }
