<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ChatParticipantModel as BaseChatParticipantModel;

    class ChatParticipantModel extends BaseChatParticipantModel
    {
        protected $fillable = [
            'chat_id',
            'chattable_id',
            'chattable_type',
        ];
    }
