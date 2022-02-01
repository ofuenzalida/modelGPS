<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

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
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class SentCommandModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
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
            return $this->belongsTo(DeviceModel::class, 'device_imei', 'imei');
        }

        public function user()
        {
            return $this->belongsTo(UserModel::class);
        }
    }
