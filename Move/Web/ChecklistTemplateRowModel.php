<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ChecklistTemplateRowModel as BaseChecklistTemplateRowModel;

    class ChecklistTemplateRowModel extends BaseChecklistTemplateRowModel
    {
        protected $fillable = [
            'template_id',
            'activity',
        ];
    }
