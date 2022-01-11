<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\User;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class SendQueueModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'send_queue';
        public    $timestamps = FALSE;

        protected $casts = [
            'user_id' => 'int',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
