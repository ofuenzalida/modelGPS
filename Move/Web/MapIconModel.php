<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\MapIconModel as BaseMapIconModel;

    class MapIconModel extends BaseMapIconModel
    {
        protected $fillable = [
            'path',
            'width',
            'height',
        ];
    }
