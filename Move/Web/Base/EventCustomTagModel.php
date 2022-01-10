<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\EventsCustom;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class EventCustomTagModel
     *
     * @property int          $event_custom_id
     * @property string       $tag
     *
     * @property EventsCustom $events_custom
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class EventCustomTagModel extends Model
    {
        protected $connection   = 'mysql_bsa_move_web';
        protected $table        = 'event_custom_tags';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'event_custom_id' => 'int',
        ];

        public function events_custom()
        {
            return $this->belongsTo(EventsCustom::class, 'event_custom_id');
        }
    }
