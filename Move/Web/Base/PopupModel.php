<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class PopupModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'popups';
        public    $timestamps = FALSE;

        protected $casts = [
            'show_every_days' => 'int',
            'active'          => 'int',
        ];
    }
