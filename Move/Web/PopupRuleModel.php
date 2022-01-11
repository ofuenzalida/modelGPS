<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\PopupRuleModel as BasePopupRuleModel;

    class PopupRuleModel extends BasePopupRuleModel
    {
        protected $fillable = [
            'popup_id',
            'rule_name',
            'field_name',
            'field_value',
        ];
    }
