<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class PopupRuleModel
     *
     * @property int         $id
     * @property int|null    $popup_id
     * @property string|null $rule_name
     * @property string|null $field_name
     * @property string|null $field_value
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class PopupRuleModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'popup_rules';
        public    $timestamps = FALSE;

        protected $casts = [
            'popup_id' => 'int',
        ];

        protected $fillable = [
            'popup_id',
            'rule_name',
            'field_name',
            'field_value',
        ];
    }
