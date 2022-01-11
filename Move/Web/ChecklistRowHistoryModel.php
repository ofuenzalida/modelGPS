<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ChecklistRowHistoryModel as BaseChecklistRowHistoryModel;

    class ChecklistRowHistoryModel extends BaseChecklistRowHistoryModel
    {
        protected $fillable = [
            'checklist_history_id',
            'checklist_id',
            'checklist_row_id',
            'template_row_id',
            'activity',
            'completed',
            'photo_path',
            'time_completed',
        ];
    }
