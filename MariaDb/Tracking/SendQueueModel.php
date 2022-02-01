<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class SendQueueModel
     *
     * @property int         $id
     * @property int         $user_id
     * @property string|null $type
     * @property string|null $data
     * @property string|null $data_type
     * @property string|null $channels
     *
     * @property User        $user
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class SendQueueModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'send_queue';
        public    $timestamps = FALSE;

        protected $casts = [
            'user_id' => 'int',
        ];

        protected $fillable = [
            'user_id',
            'type',
            'data',
            'data_type',
            'channels',
        ];

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }
    }
