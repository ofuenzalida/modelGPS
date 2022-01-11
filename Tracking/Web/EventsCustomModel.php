<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class EventsCustomModel
     *
     * @property int             $id
     * @property int|null        $user_id
     * @property string          $protocol
     * @property string          $conditions
     * @property string          $message
     * @property bool            $always
     *
     * @property AlertEventPivot $alert_event_pivot
     * @property EventCustomTag  $event_custom_tag
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class EventsCustomModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'events_custom';
        public    $timestamps = FALSE;

        protected $casts = [
            'user_id' => 'int',
            'always'  => 'bool',
        ];

        protected $fillable = [
            'user_id',
            'protocol',
            'conditions',
            'message',
            'always',
        ];

        public function alert_event_pivot()
        {
            return $this->hasOne(AlertEventPivot::class, 'event_id');
        }

        public function event_custom_tag()
        {
            return $this->hasOne(EventCustomTag::class, 'event_custom_id');
        }
    }
