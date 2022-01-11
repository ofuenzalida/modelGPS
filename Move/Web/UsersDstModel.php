<?php

    namespace App\Models\Bsa\Move\Web;

    use App\Models\Bsa\Move\Web\Base\UsersDstModel as BaseUsersDstModel;

    class UsersDstModel extends BaseUsersDstModel
    {
        protected $fillable = [
            'country_id',
            'date_from',
            'date_to',
            'month_from',
            'week_pos_from',
            'week_day_from',
            'time_from',
            'month_to',
            'week_pos_to',
            'week_day_to',
            'time_to',
        ];
    }
