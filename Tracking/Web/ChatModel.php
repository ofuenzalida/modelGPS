<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class ChatModel
     *
     * @property int    $id
     * @property Carbon $created_at
     * @property Carbon $updated_at
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class ChatModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'chats';
    }
