<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ChecklistRowModel as BaseChecklistRowModel;

    class ChecklistRowModel extends BaseChecklistRowModel
    {
        protected $fillable = [
            'checklist_id',
            'template_row_id',
            'activity',
            'completed',
            'photo_path',
            'time_completed',
        ];
    }
