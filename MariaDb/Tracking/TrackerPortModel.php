<?php

    namespace App\Models\Bsa\MariaDb\Tracking;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class TrackerPortModel
     *
     * @property bool   $active
     * @property string $port
     * @property string $name
     * @property string $extra
     *
     * @package App\Models\Bsa\MariaDb\Tracking
     */
    class TrackerPortModel extends Model
    {
        protected $connection   = 'mysql_bsa_tracking';
        protected $table        = 'tracker_ports';
        protected $primaryKey   = 'port';
        public    $incrementing = FALSE;
        public    $timestamps   = FALSE;

        protected $casts = [
            'active' => 'bool',
        ];

        protected $fillable = [
            'active',
            'name',
            'extra',
        ];
    }
