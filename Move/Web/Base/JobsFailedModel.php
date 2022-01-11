<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class JobsFailedModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'jobs_failed';
        public    $timestamps = FALSE;

        protected $dates = [
            'failed_at',
        ];
    }
