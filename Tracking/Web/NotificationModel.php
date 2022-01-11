<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class NotificationModel extends Model
    {
        protected $connection   = 'mysql_tracking_web';
        protected $table        = 'notifications';
        public    $incrementing = FALSE;

        protected $casts = [
            'notifiable_id' => 'int',
        ];

        protected $dates = [
            'read_at',
        ];

        protected $fillable = [
            'type',
            'notifiable_id',
            'notifiable_type',
            'data',
            'read_at',
        ];
    }
