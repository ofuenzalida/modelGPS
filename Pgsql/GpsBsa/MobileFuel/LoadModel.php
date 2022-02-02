<?php

    namespace App\Models\Bsa\Pgsql\GpsBsa\MobileFuel;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class LoadModel
     *
     * @property int                      $id
     * @property int|null                 $vehicles_types_id
     * @property int|null                 $vehicles_id
     * @property int|null                 $vehicles_informations_id
     * @property int|null                 $pumps_id
     * @property int|null                 $guards_id
     * @property int|null                 $plants_id
     * @property float|null               $counter_initial
     * @property float|null               $counter_final
     * @property float|null               $liters_consumed
     * @property int|null                 $odometer
     * @property int|null                 $horometer
     * @property string|null              $observation
     * @property Carbon|null              $created_at
     * @property Carbon|null              $updated_at
     * @property string|null              $deleted_at
     *
     * @property VehiclesType|null        $vehicles_type
     * @property Input|null               $input
     * @property VehiclesInformation|null $vehicles_information
     * @property Pump|null                $pump
     * @property Guard|null               $guard
     *
     * @package App\Models\Bsa\Pgsql\GpsBsa\MobileFuel
     */
    class LoadModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'mobile_fuel.load';

        protected $casts = [
            'vehicles_types_id'        => 'int',
            'vehicles_id'              => 'int',
            'vehicles_informations_id' => 'int',
            'pumps_id'                 => 'int',
            'guards_id'                => 'int',
            'plants_id'                => 'int',
            'counter_initial'          => 'float',
            'counter_final'            => 'float',
            'liters_consumed'          => 'float',
            'odometer'                 => 'int',
            'horometer'                => 'int',
        ];

        protected $fillable = [
            'vehicles_types_id',
            'vehicles_id',
            'vehicles_informations_id',
            'pumps_id',
            'guards_id',
            'plants_id',
            'counter_initial',
            'counter_final',
            'liters_consumed',
            'odometer',
            'horometer',
            'observation',
        ];

        public function vehicles_type()
        {
            return $this->belongsTo(VehiclesTypeModel::class, 'vehicles_types_id');
        }

        public function input()
        {
            return $this->belongsTo(InputModel::class, 'plants_id');
        }

        public function vehicles_information()
        {
            return $this->belongsTo(VehiclesInformationModel::class, 'vehicles_informations_id');
        }

        public function pump()
        {
            return $this->belongsTo(PumpModel::class, 'pumps_id');
        }

        public function guardModel()
        {
            return $this->belongsTo(GuardModel::class, 'guards_id');
        }
    }
