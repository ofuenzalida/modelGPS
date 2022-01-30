<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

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
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class AlertEventPivotModel extends Model
    {
        protected $connection   = 'mysql_bsa_tracking';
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
            return $this->belongsTo(AlertModel::class);
        }

        public function events_custom()
        {
            return $this->belongsTo(EventsCustomModel::class, 'event_id');
        }
    }
