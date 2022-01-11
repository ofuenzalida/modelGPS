<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Device;
    use App\Models\Bsa\Move\Web\Geofence;
    use App\Models\Bsa\Move\Web\User;
    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ReportModel
     *
     * @property int                   $id
     * @property int                   $user_id
     * @property string|null           $title
     * @property int|null              $type
     * @property string|null           $format
     * @property bool|null             $show_addresses
     * @property bool|null             $zones_instead
     * @property int|null              $stops
     * @property float|null            $speed_limit
     * @property bool|null             $daily
     * @property string                $daily_time
     * @property bool|null             $weekly
     * @property string                $weekly_time
     * @property string|null           $email
     * @property Carbon|null           $weekly_email_sent
     * @property Carbon|null           $daily_email_sent
     * @property string|null           $from_format
     * @property string|null           $to_format
     * @property string|null           $parameters
     * @property string|null           $metas
     * @property int|null              $attempts
     *
     * @property User                  $user
     * @property Collection|Device[]   $devices
     * @property Collection|Geofence[] $geofences
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class ReportModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'reports';
        public    $timestamps = FALSE;

        protected $casts = [
            'user_id'        => 'int',
            'type'           => 'int',
            'show_addresses' => 'bool',
            'zones_instead'  => 'bool',
            'stops'          => 'int',
            'speed_limit'    => 'float',
            'daily'          => 'bool',
            'weekly'         => 'bool',
            'attempts'       => 'int',
        ];

        protected $dates = [
            'weekly_email_sent',
            'daily_email_sent',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function devices()
        {
            return $this->belongsToMany(Device::class, 'report_device_pivot');
        }

        public function geofences()
        {
            return $this->belongsToMany(Geofence::class, 'report_geofence_pivot');
        }
    }
