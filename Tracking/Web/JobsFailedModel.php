<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class JobsFailedModel
     *
     * @property int    $id
     * @property string $connection
     * @property string $queue
     * @property string $payload
     * @property Carbon $failed_at
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class JobsFailedModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'jobs_failed';
        public    $timestamps = FALSE;

        protected $dates = [
            'failed_at',
        ];

        protected $fillable = [
            'connection',
            'queue',
            'payload',
            'failed_at',
        ];
    }
