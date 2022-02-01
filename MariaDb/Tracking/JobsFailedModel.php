<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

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
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class JobsFailedModel extends Model
    {
        protected $connection = 'mysql_bsa_tracking';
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
