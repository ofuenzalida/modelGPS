<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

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
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class ChatParticipantModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'chat_participants';

        protected $casts = [
            'chat_id'      => 'int',
            'chattable_id' => 'int',
        ];

        protected $fillable = [
            'chat_id',
            'chattable_id',
            'chattable_type',
        ];
    }
