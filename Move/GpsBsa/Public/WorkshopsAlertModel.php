<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\SoftDeletes;

    /**
     * Class WorkshopsAlertModel
     *
     * @property int               $id
     * @property int               $active
     * @property string            $name
     * @property int|null          $sound
     * @property int|null          $push
     * @property int|null          $mail
     * @property string|null       $mail_input
     * @property int|null          $webhook
     * @property string|null       $webhook_input
     * @property int               $workshops_geofences_id
     * @property int               $alerts_type_id
     * @property Carbon|null       $created_at
     * @property Carbon|null       $updated_at
     * @property string|null       $deleted_at
     *
     * @property WorkshopsGeofence $workshops_geofence
     * @property AlertsType        $alerts_type
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class WorkshopsAlertModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'workshops_alerts';

        protected $casts = [
            'active'                 => 'int',
            'sound'                  => 'int',
            'push'                   => 'int',
            'mail'                   => 'int',
            'webhook'                => 'int',
            'workshops_geofences_id' => 'int',
            'alerts_type_id'         => 'int',
        ];

        protected $fillable = [
            'active',
            'name',
            'sound',
            'push',
            'mail',
            'mail_input',
            'webhook',
            'webhook_input',
            'workshops_geofences_id',
            'alerts_type_id',
        ];

        public function workshops_geofence()
        {
            return $this->belongsTo(WorkshopsGeofence::class, 'workshops_geofences_id');
        }

        public function alerts_type()
        {
            return $this->belongsTo(AlertsType::class);
        }
    }
