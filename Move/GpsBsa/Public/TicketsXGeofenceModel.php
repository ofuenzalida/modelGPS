<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class TicketsXGeofenceModel
     *
     * @property int         $id
     * @property int         $ticket_id
     * @property int|null    $geofence_id
     * @property string|null $latitude
     * @property string|null $longitude
     * @property int|null    $user_id
     * @property int|null    $truck_status
     * @property bool|null   $alert_active
     * @property bool|null   $can_deleted
     * @property Carbon|null $can_deleted_at
     * @property Carbon|null $created_at
     * @property Carbon|null $updated_at
     * @property string|null $deleted_at
     *
     * @property Ticket      $ticket
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class TicketsXGeofenceModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'tickets_x_geofences';

        protected $casts = [
            'ticket_id'    => 'int',
            'geofence_id'  => 'int',
            'user_id'      => 'int',
            'truck_status' => 'int',
            'alert_active' => 'bool',
            'can_deleted'  => 'bool',
        ];

        protected $dates = [
            'can_deleted_at',
        ];

        protected $fillable = [
            'ticket_id',
            'geofence_id',
            'latitude',
            'longitude',
            'user_id',
            'truck_status',
            'alert_active',
            'can_deleted',
            'can_deleted_at',
        ];

        public function ticket()
        {
            return $this->belongsTo(Ticket::class);
        }
    }
