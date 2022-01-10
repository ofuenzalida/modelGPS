<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class ChatMessagesToUserModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'chat_messages_to_user';

        protected $casts = [
            'user_id'    => 'int',
            'message_id' => 'int',
        ];

        protected $dates = [
            'read_at',
        ];
    }
