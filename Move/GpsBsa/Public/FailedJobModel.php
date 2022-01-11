<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\GpsBsa\Public;

    use Carbon\Carbon;
    use Illuminate\Database\Eloquent\Model;

    /**
     * Class FailedJobModel
     *
     * @property int    $id
     * @property string $connection
     * @property string $queue
     * @property string $payload
     * @property string $exception
     * @property Carbon $failed_at
     *
     * @package App\Models\Bsa\Move\GpsBsa\Public
     */
    class FailedJobModel extends Model
    {
        protected $connection = 'pgsql_bsa_move_gps_bsa';
        protected $table      = 'failed_jobs';
        public    $timestamps = FALSE;

        protected $dates = [
            'failed_at',
        ];

        protected $fillable = [
            'connection',
            'queue',
            'payload',
            'exception',
            'failed_at',
        ];
    }
