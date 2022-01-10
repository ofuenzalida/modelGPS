<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\ConfigModel as BaseConfigModel;

    class ConfigModel extends BaseConfigModel
    {
        protected $fillable = [
            'title',
            'value',
        ];
    }
