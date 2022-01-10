<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class NotificationModel
     *
     * @property string      $id
     * @property string      $type
     * @property int         $notifiable_id
     * @property string      $notifiable_type
     * @property string      $data
     * @property Carbon|null $read_at
     * @property Carbon      $created_at
     * @property Carbon      $updated_at
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class NotificationModel extends Model
    {
        protected $connection   = 'mysql_bsa_move_web';
        protected $table        = 'notifications';
        public    $incrementing = FALSE;

        protected $casts = [
            'notifiable_id' => 'int',
        ];

        protected $dates = [
            'read_at',
        ];
    }
