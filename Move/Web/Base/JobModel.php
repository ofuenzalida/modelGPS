<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Move\Web\Base;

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
     * @package App\Models\Bsa\Move\Web\Base
     */
    class JobModel extends Model
    {
        protected $connection = 'mysql_bsa_move_web';
        protected $table      = 'jobs';
        public    $timestamps = FALSE;

        protected $casts = [
            'attempts'     => 'int',
            'reserved'     => 'int',
            'reserved_at'  => 'int',
            'available_at' => 'int',
            'created_at'   => 'int',
        ];
    }
