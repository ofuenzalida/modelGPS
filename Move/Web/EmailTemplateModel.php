<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\EmailTemplateModel as BaseEmailTemplateModel;

    class EmailTemplateModel extends BaseEmailTemplateModel
    {
        protected $fillable = [
            'name',
            'title',
            'note',
        ];
    }
