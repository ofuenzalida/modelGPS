<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ChecklistHistoryModel as BaseChecklistHistoryModel;

    class ChecklistHistoryModel extends BaseChecklistHistoryModel
    {
        protected $fillable = [
            'template_id',
            'checklist_id',
            'service_id',
            'name',
            'type',
            'signature',
            'time_completed',
        ];
    }
