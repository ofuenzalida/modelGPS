<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ChatMessagesToUserModel
     *
     * @property int         $id
     * @property int         $user_id
     * @property int         $message_id
     * @property Carbon|null $read_at
     * @property Carbon      $created_at
     * @property Carbon      $updated_at
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class ChatMessagesToUserModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'chat_messages_to_user';

        protected $casts = [
            'user_id'    => 'int',
            'message_id' => 'int',
        ];

        protected $dates = [
            'read_at',
        ];

        protected $fillable = [
            'user_id',
            'message_id',
            'read_at',
        ];
    }
