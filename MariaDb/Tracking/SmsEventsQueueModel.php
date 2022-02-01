<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class SmsEventsQueueModel
     *
     * @property int         $id
     * @property int         $user_id
     * @property string|null $phone
     * @property string|null $message
     * @property Carbon      $created_at
     * @property Carbon      $updated_at
     *
     * @property User        $user
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class SmsEventsQueueModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'sms_events_queue';

        protected $casts = [
            'user_id' => 'int',
        ];

        protected $fillable = [
            'user_id',
            'phone',
            'message',
        ];

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }
    }
