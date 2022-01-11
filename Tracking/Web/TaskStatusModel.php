<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class TaskStatusModel
     *
     * @property int         $id
     * @property int         $task_id
     * @property int         $status
     * @property string|null $comment
     * @property Carbon      $created_at
     * @property Carbon      $updated_at
     *
     * @property Task        $task
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class TaskStatusModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'task_status';

        protected $casts = [
            'task_id' => 'int',
            'status'  => 'int',
        ];

        protected $fillable = [
            'task_id',
            'status',
            'comment',
        ];

        public function task()
        {
            return $this->belongsTo(Task::class);
        }
    }
