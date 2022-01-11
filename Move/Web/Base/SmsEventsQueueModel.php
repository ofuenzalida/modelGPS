<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\User;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class SmsEventsQueueModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'sms_events_queue';

        protected $casts = [
            'user_id' => 'int',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
