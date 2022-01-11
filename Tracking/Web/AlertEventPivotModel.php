<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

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
     * @package App\Models\Bsa\Tracking\Web
     */
    class AlertEventPivotModel extends Model
    {
        protected $connection   = 'mysql_tracking_web';
        protected $table        = 'alert_event_pivot';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'alert_id' => 'int',
            'event_id' => 'int',
        ];

        protected $fillable = [
            'alert_id',
            'event_id',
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
