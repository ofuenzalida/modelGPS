<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class PopupRuleModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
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
