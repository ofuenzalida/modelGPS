<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\PopupModel as BasePopupModel;

    class PopupModel extends BasePopupModel
    {
        protected $fillable = [
            'title',
            'content',
            'position',
            'show_every_days',
            'active',
        ];
    }
