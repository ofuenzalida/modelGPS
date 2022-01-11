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
     * Class DevicesAlertModel
     *
     * @property int                          $id
     * @property int                          $active
     * @property string                       $name
     * @property int|null                     $sound
     * @property int|null                     $push
     * @property int|null                     $mail
     * @property string|null                  $mail_input
     * @property int|null                     $webhook
     * @property string|null                  $webhook_input
     * @property int                          $alerts_type_id
     * @property Carbon|null                  $created_at
     * @property Carbon|null                  $updated_at
     * @property string|null                  $deleted_at
     *
     * @property AlertsType                   $alerts_type
     * @property Collection|AlertsGeofence[]  $alerts_geofences
     * @property Collection|DevicesHasAlert[] $devices_has_alerts
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class DevicesAlertModel extends Model
    {
        use SoftDeletes;

        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'devices_alerts';

        protected $casts = [
            'active'         => 'int',
            'sound'          => 'int',
            'push'           => 'int',
            'mail'           => 'int',
            'webhook'        => 'int',
            'alerts_type_id' => 'int',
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
            'alerts_type_id',
        ];

        public function alerts_type()
        {
            return $this->belongsTo(AlertsType::class);
        }

        public function alerts_geofences()
        {
            return $this->hasMany(AlertsGeofenceModel::class, 'alerts_id');
        }

        public function devices_has_alerts()
        {
            return $this->hasMany(DevicesHasAlertModel::class, 'alerts_id');
        }
    }
