<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class TicketsMovementModel
     *
     * @property int          $id
     * @property string       $state
     * @property int|null     $vehicles_id
     * @property int|null     $tickets_id
     * @property int|null     $plants_id
     * @property Carbon|null  $created_at
     * @property Carbon|null  $updated_at
     * @property string|null  $deleted_at
     * @property string|null  $latitude
     * @property string|null  $longitude
     * @property string|null  $polygon_color
     * @property string|null  $polygon_color_border
     * @property string|null  $polygon_color_tag
     *
     * @property Vehicle|null $vehicle
     * @property Ticket|null  $ticket
     * @property Plant|null   $plant
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class TicketsMovementModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'tickets_movements';

        protected $casts = [
            'vehicles_id' => 'int',
            'tickets_id'  => 'int',
            'plants_id'   => 'int',
        ];

        protected $fillable = [
            'state',
            'vehicles_id',
            'tickets_id',
            'plants_id',
            'latitude',
            'longitude',
            'polygon_color',
            'polygon_color_border',
            'polygon_color_tag',
        ];

        public function vehicle()
        {
            return $this->belongsTo(VehicleModel::class, 'vehicles_id');
        }

        public function ticket()
        {
            return $this->belongsTo(TicketModel::class, 'tickets_id');
        }

        public function plant()
        {
            return $this->belongsTo(PlantModel::class, 'plants_id');
        }
    }
