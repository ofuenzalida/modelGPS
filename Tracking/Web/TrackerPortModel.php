<?php

    /**
     * Created by Reliese Model.
     */

    namespace App\Models\Bsa\Tracking\Web;

    use Illuminate\Database\Eloquent\Model;

    /**
     * Class TrackerPortModel
     *
     * @property bool   $active
     * @property string $port
     * @property string $name
     * @property string $extra
     *
     * @package App\Models\Bsa\Tracking\Web
     */
    class TrackerPortModel extends Model
    {
        protected $connection   = 'mysql_tracking_web';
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
