<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class DeviceServiceModel
     *
     * @property int                           $id
     * @property int|null                      $user_id
     * @property int|null                      $device_id
     * @property string                        $name
     * @property string|null                   $expiration_by
     * @property int                           $interval
     * @property string|null                   $last_service
     * @property int                           $trigger_event_left
     * @property bool                          $renew_after_expiration
     * @property float                         $expires
     * @property Carbon|null                   $expires_date
     * @property float                         $remind
     * @property Carbon|null                   $remind_date
     * @property bool                          $event_sent
     * @property bool                          $expired
     * @property string|null                   $email
     * @property string|null                   $mobile_phone
     * @property string|null                   $description
     *
     * @property Device|null                   $device
     * @property User|null                     $user
     * @property Collection|Checklist[]        $checklists
     * @property Collection|ChecklistHistory[] $checklist_histories
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class DeviceServiceModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'device_services';
        public    $timestamps = FALSE;

        protected $casts = [
            'user_id'                => 'int',
            'device_id'              => 'int',
            'interval'               => 'int',
            'trigger_event_left'     => 'int',
            'renew_after_expiration' => 'bool',
            'expires'                => 'float',
            'remind'                 => 'float',
            'event_sent'             => 'bool',
            'expired'                => 'bool',
        ];

        protected $dates = [
            'expires_date',
            'remind_date',
        ];

        protected $fillable = [
            'user_id',
            'device_id',
            'name',
            'expiration_by',
            'interval',
            'last_service',
            'trigger_event_left',
            'renew_after_expiration',
            'expires',
            'expires_date',
            'remind',
            'remind_date',
            'event_sent',
            'expired',
            'email',
            'mobile_phone',
            'description',
        ];

        public function device()
        {
            return $this->belongsTo(DeviceModel::class);
        }

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }

        public function checklists()
        {
            return $this->hasMany(ChecklistModel::class, 'service_id');
        }

        public function checklist_histories()
        {
            return $this->hasMany(ChecklistHistoryModel::class, 'service_id');
        }
    }
