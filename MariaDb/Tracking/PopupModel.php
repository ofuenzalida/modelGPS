<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class PopupModel
     *
     * @property int         $id
     * @property string|null $title
     * @property string|null $content
     * @property string|null $position
     * @property int|null    $show_every_days
     * @property int|null    $active
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class PopupModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
        protected $table      = 'popups';
        public    $timestamps = FALSE;

        protected $casts = [
            'show_every_days' => 'int',
            'active'          => 'int',
        ];

        protected $fillable = [
            'title',
            'content',
            'position',
            'show_every_days',
            'active',
        ];
    }
