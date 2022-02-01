<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class EventCustomTagModel
     *
     * @property int          $event_custom_id
     * @property string       $tag
     *
     * @property EventsCustom $events_custom
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class EventCustomTagModel extends Model
    {
        protected $connection   = 'mysql_bsa_tracking';
        protected $table        = 'event_custom_tags';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'event_custom_id' => 'int',
        ];

        protected $fillable = [
            'event_custom_id',
            'tag',
        ];

        public function events_custom()
        {
            return $this->belongsTo(EventsCustomModel::class, 'event_custom_id');
        }
    }
