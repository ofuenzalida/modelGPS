<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Collection;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class TaskModel
     *
     * @property int                     $id
     * @property int                     $device_id
     * @property int                     $user_id
     * @property string|null             $title
     * @property string|null             $comment
     * @property int                     $priority
     * @property int                     $status
     * @property string|null             $invoice_number
     * @property string                  $pickup_address
     * @property float                   $pickup_address_lat
     * @property float                   $pickup_address_lng
     * @property Carbon                  $pickup_time_from
     * @property Carbon                  $pickup_time_to
     * @property string                  $delivery_address
     * @property float                   $delivery_address_lat
     * @property float                   $delivery_address_lng
     * @property Carbon                  $delivery_time_from
     * @property Carbon                  $delivery_time_to
     * @property Carbon                  $created_at
     * @property Carbon                  $updated_at
     *
     * @property Device                  $device
     * @property User                    $user
     * @property Collection|TaskStatus[] $task_statuses
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class TaskModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'tasks';

        protected $casts = [
            'device_id'            => 'int',
            'user_id'              => 'int',
            'priority'             => 'int',
            'status'               => 'int',
            'pickup_address_lat'   => 'float',
            'pickup_address_lng'   => 'float',
            'delivery_address_lat' => 'float',
            'delivery_address_lng' => 'float',
        ];

        protected $dates = [
            'pickup_time_from',
            'pickup_time_to',
            'delivery_time_from',
            'delivery_time_to',
        ];

        protected $fillable = [
            'device_id',
            'user_id',
            'title',
            'comment',
            'priority',
            'status',
            'invoice_number',
            'pickup_address',
            'pickup_address_lat',
            'pickup_address_lng',
            'pickup_time_from',
            'pickup_time_to',
            'delivery_address',
            'delivery_address_lat',
            'delivery_address_lng',
            'delivery_time_from',
            'delivery_time_to',
        ];

        public function device()
        {
            return $this->belongsTo(Device::class);
        }

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function task_statuses()
        {
            return $this->hasMany(TaskStatus::class);
        }
    }
