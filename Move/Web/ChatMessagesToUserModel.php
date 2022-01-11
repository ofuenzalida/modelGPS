<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ChatMessagesToUserModel as BaseChatMessagesToUserModel;

    class ChatMessagesToUserModel extends BaseChatMessagesToUserModel
    {
        protected $fillable = [
            'user_id',
            'message_id',
            'read_at',
        ];
    }
