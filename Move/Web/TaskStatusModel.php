<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\TaskStatusModel as BaseTaskStatusModel;

    class TaskStatusModel extends BaseTaskStatusModel
    {
        protected $fillable = [
            'task_id',
            'status',
            'comment',
        ];
    }
