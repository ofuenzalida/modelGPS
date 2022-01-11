<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ChecklistModel as BaseChecklistModel;

    class ChecklistModel extends BaseChecklistModel
    {
        protected $fillable = [
            'template_id',
            'service_id',
            'name',
            'type',
            'signature',
            'time_completed',
        ];
    }
