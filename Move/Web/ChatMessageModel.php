<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ChatMessageModel as BaseChatMessageModel;

    class ChatMessageModel extends BaseChatMessageModel
    {
        protected $fillable = [
            'chat_id',
            'sender_id',
            'content',
            'type',
        ];
    }
