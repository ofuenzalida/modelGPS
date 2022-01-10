<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\SmsTemplateModel as BaseSmsTemplateModel;

    class SmsTemplateModel extends BaseSmsTemplateModel
    {
        protected $fillable = [
            'name',
            'title',
            'note',
        ];
    }
