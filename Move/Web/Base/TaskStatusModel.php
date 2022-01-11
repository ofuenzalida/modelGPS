<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Task;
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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class TaskStatusModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'task_status';

        protected $casts = [
            'task_id' => 'int',
            'status'  => 'int',
        ];

        public function task()
        {
            return $this->belongsTo(Task::class);
        }
    }
