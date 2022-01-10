<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

    use App\Models\Bsa\Move\Web\Alert;
    use App\Models\Bsa\Move\Web\EventsCustom;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class AlertEventPivotModel
     *
     * @property int          $alert_id
     * @property int          $event_id
     *
     * @property Alert        $alert
     * @property EventsCustom $events_custom
     *
     * @package App\Models\Bsa\Move\Web\Base
     */
    class AlertEventPivotModel extends Model
    {
        protected $connection   = 'mysql_bsa_move_web';
        protected $table        = 'alert_event_pivot';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'alert_id' => 'int',
            'event_id' => 'int',
        ];

        public function alert()
        {
            return $this->belongsTo(Alert::class);
        }

        public function events_custom()
        {
            return $this->belongsTo(EventsCustom::class, 'event_id');
        }
    }
