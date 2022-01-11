<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class SentCommandModel
     *
     * @property int         $id
     * @property int         $user_id
     * @property string      $device_imei
     * @property string      $connection
     * @property string      $command
     * @property string|null $parameters
     * @property int         $status
     * @property Carbon      $created_at
     * @property Carbon      $updated_at
     * @property int         $actor_id
     * @property string      $actor_type
     * @property string|null $response
     * @property int|null    $template_id
     *
     * @property Device      $device
     * @property User        $user
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class SentCommandModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'sent_commands';

        protected $casts = [
            'user_id'     => 'int',
            'status'      => 'int',
            'actor_id'    => 'int',
            'template_id' => 'int',
        ];

        protected $fillable = [
            'user_id',
            'device_imei',
            'connection',
            'command',
            'parameters',
            'status',
            'actor_id',
            'actor_type',
            'response',
            'template_id',
        ];

        public function device()
        {
            return $this->belongsTo(Device::class, 'device_imei', 'imei');
        }

        public function user()
        {
            return $this->belongsTo(User::class);
        }
    }
