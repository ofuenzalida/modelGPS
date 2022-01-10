<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ChecklistTemplateModel as BaseChecklistTemplateModel;

    class ChecklistTemplateModel extends BaseChecklistTemplateModel
    {
        protected $fillable = [
            'name',
            'type',
        ];
    }
