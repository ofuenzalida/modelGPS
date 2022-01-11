<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ChatModel
     *
     * @property int    $id
     * @property Carbon $created_at
     * @property Carbon $updated_at
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class ChatModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'chats';
    }
