<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ChatParticipantModel
     *
     * @property int    $id
     * @property int    $chat_id
     * @property int    $chattable_id
     * @property string $chattable_type
     * @property Carbon $created_at
     * @property Carbon $updated_at
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class ChatParticipantModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'chat_participants';

        protected $casts = [
            'chat_id'      => 'int',
            'chattable_id' => 'int',
        ];
    }
