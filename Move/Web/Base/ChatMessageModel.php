<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ChatMessageModel
     *
     * @property int    $id
     * @property int    $chat_id
     * @property int    $sender_id
     * @property string $content
     * @property int    $type
     * @property Carbon $created_at
     * @property Carbon $updated_at
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class ChatMessageModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'chat_messages';

        protected $casts = [
            'chat_id'   => 'int',
            'sender_id' => 'int',
            'type'      => 'int',
        ];
    }
