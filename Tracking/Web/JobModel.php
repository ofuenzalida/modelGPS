<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class JobModel
     *
     * @property int      $id
     * @property string   $queue
     * @property string   $payload
     * @property int      $attempts
     * @property int      $reserved
     * @property int|null $reserved_at
     * @property int      $available_at
     * @property int      $created_at
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class JobModel extends Model
    {
        protected $connection = 'mysql_tracking_web';
        protected $table      = 'jobs';
        public    $timestamps = FALSE;

        protected $casts = [
            'attempts'     => 'int',
            'reserved'     => 'int',
            'reserved_at'  => 'int',
            'available_at' => 'int',
            'created_at'   => 'int',
        ];

        protected $fillable = [
            'queue',
            'payload',
            'attempts',
            'reserved',
            'reserved_at',
            'available_at',
        ];
    }
